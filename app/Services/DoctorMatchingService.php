<?php

namespace App\Services;

use App\Models\DoctorProfile;
use App\Support\Fmt;
use Illuminate\Support\Str;

/**
 * In-house, zero-cost matching. Score = condition relevance (max 85) + location (max 25) + availability (max 10).
 */
class DoctorMatchingService
{
    private const STOP = ['the', 'and', 'for', 'with', 'have', 'has', 'been', 'from', 'that', 'this', 'very', 'since', 'days', 'day', 'pain', 'problem'];

    public function __construct(private SlotService $slots) {}

    public function match(string $symptom, ?string $city, ?string $area): array
    {
        $q = Str::lower(trim($symptom));
        $tokens = $this->tokens($q);
        $inferred = $this->inferSpecialties($q);
        $city = Str::lower(trim((string) $city));
        $area = Str::lower(trim((string) $area));

        $candidates = DoctorProfile::query()
            ->where('is_complete', true)
            ->whereHas('user', fn ($u) => $u->where('is_active', true))
            ->with(['user:id,name,phone', 'diseases', 'schedules'])
            ->get();

        $scored = $candidates->map(function (DoctorProfile $p) use ($q, $tokens, $inferred) {
            [$rel, $reasons] = $this->relevance($p, $q, $tokens, $inferred);

            return ['p' => $p, 'rel' => $rel, 'reasons' => $reasons];
        });

        $matched = $scored->filter(fn ($r) => $r['rel'] > 0);
        $fallback = false;

        if ($matched->isEmpty()) {
            $fallback = true;
            $matched = $scored
                ->filter(fn ($r) => Str::contains(Str::lower((string) $r['p']->specialization), ['general', 'family']))
                ->map(function ($r) {
                    $r['rel'] = 10;
                    $r['reasons'][] = 'General practitioner: a sensible first stop';

                    return $r;
                });
        }

        $results = $matched->map(function ($r) use ($city, $area) {
            $p = $r['p'];
            $reasons = $r['reasons'];
            $loc = 0;
            $pc = Str::lower(trim((string) $p->city));
            $pa = Str::lower(trim((string) $p->area));

            if ($city !== '' && $pc === $city) {
                $loc += 15;
                $reasons[] = 'Same city: '.$p->city;
            }
            if ($area !== '' && $pa !== '' && (Str::contains($pa, $area) || Str::contains($area, $pa))) {
                $loc += 10;
                $reasons[] = 'Same area: '.$p->area;
            }

            $next = $this->slots->nextAvailable($p);
            $avail = 0;
            if ($next) {
                $days = (int) round(($next['date']->timestamp - today()->timestamp) / 86400);
                $avail = $days <= 0 ? 10 : ($days <= 2 ? 7 : 4);
                $reasons[] = 'Next opening '.$next['date']->format('D d M').' at '.Fmt::time($next['time']);
            } else {
                $reasons[] = 'No open slots in the next 14 days';
            }

            $total = $r['rel'] + $loc + $avail;

            return [
                'doctor' => $p,
                'score' => $total,
                'percent' => min(100, (int) round($total / 105 * 100)),
                'next' => $next,
                'reasons' => $reasons,
            ];
        })->sortByDesc('score')->values();

        return ['results' => $results, 'fallback' => $fallback, 'inferred' => $inferred];
    }

    private function relevance(DoctorProfile $p, string $q, array $tokens, array $inferred): array
    {
        $score = 0;
        $reasons = [];
        $best = 0;
        $hits = [];

        foreach ($p->diseases as $d) {
            $name = Str::lower($d->name);
            $v = 0;
            if (strlen($q) >= 3 && (Str::contains($q, $name) || Str::contains($name, $q))) {
                $v = 50;
            } else {
                foreach ($tokens as $t) {
                    if (Str::contains($name, $t)) {
                        $v = 35;
                        break;
                    }
                }
            }
            if ($v > 0) {
                $hits[] = $d->name;
                $best = max($best, $v);
            }
        }
        if ($hits) {
            $score += $best;
            $reasons[] = 'Treats: '.implode(', ', array_slice($hits, 0, 3));
        }

        $spec = Str::lower((string) $p->specialization);
        if ($spec !== '' && in_array($spec, $inferred, true)) {
            $score += 30;
            $reasons[] = 'Specialty fits your symptoms: '.$p->specialization;
        } else {
            foreach ($tokens as $t) {
                if ($spec !== '' && Str::contains($spec, $t)) {
                    $score += 20;
                    $reasons[] = 'Specialty: '.$p->specialization;
                    break;
                }
            }
        }

        $text = Str::lower($p->bio.' '.$p->qualification);
        foreach ($tokens as $t) {
            if ($score > 0 && Str::contains($text, $t)) {
                $score += 5;
                break;
            }
        }

        return [$score, $reasons];
    }

    private function tokens(string $q): array
    {
        return collect(preg_split('/[^\pL\pN]+/u', $q, -1, PREG_SPLIT_NO_EMPTY))
            ->filter(fn ($t) => mb_strlen($t) >= 3 && ! in_array($t, self::STOP, true))
            ->unique()->values()->all();
    }

    private function inferSpecialties(string $q): array
    {
        $out = [];
        foreach (config('clinic.specialty_keywords') as $specialty => $words) {
            foreach ($words as $w) {
                if (Str::contains($q, $w)) {
                    $out[] = Str::lower($specialty);
                    break;
                }
            }
        }

        return $out;
    }
}
