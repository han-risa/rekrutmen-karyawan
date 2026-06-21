<?php

namespace App\Http\Controllers;

use App\Models\Kandidat;
use App\Models\Skor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\StoreKandidatRequest;
use App\Http\Requests\UpdateKandidatRequest;

class SeleksiController extends Controller
{
    public function deviation(Request $request)
    {
        $item = Skor::all();
        $namas = Kandidat::all();
        $nama = array();
        
        $c1Max = Skor::max('lama_kerja') ?: 1;
        $c2Max = Skor::max('prestasi_kerja') ?: 1;
        $c3Max = Skor::max('pendidikan') ?: 1;
        $c4Max = Skor::max('usia') ?: 1;
        $c5Max = Skor::max('wawancara') ?: 1;
        $c6Max = Skor::max('sikap_perilaku') ?: 1;

        $c1Min = Skor::min('lama_kerja') ?: 0;
        $c2Min = Skor::min('prestasi_kerja') ?: 0;
        $c3Min = Skor::min('pendidikan') ?: 0;
        $c4Min = Skor::min('usia') ?: 0;
        $c5Min = Skor::min('wawancara') ?: 0;
        $c6Min = Skor::min('sikap_perilaku') ?: 0;

        $c1 = array();
        $c2 = array();
        $c3 = array();
        $c4 = array();
        $c5 = array();
        $c6 = array();
        $itemRow = $item->count();
        $entWeight = $this->entropy();

        $i = 0;
        foreach ($namas as $val) {
            $nama[$i] = $val->nama;
            $i++;
        }

        $i = 0;
        foreach ($item as $val) {
            $c1[$i] = $val->lama_kerja;
            $c2[$i] = $val->prestasi_kerja;
            $c3[$i] = $val->pendidikan;
            $c4[$i] = $val->usia;
            $c5[$i] = $val->wawancara;
            $c6[$i] = $val->sikap_perilaku;
            $i++;
        }

        $c = array($c1, $c2, $c3, $c4, $c5, $c6);
        $cMin = array($c1Min, $c2Min, $c3Min, $c4Min, $c5Min, $c6Min);
        $cMax = array($c1Max, $c2Max, $c3Max, $c4Max, $c5Max, $c6Max);

        $d = array();
        for ($i = 0; $i < 6; $i++) {
            $d[$i] = array();
            $diff = $cMax[$i] - $cMin[$i];
            for ($j = 0; $j < $itemRow; $j++) {
                $d[$i][$j] = ($diff == 0) ? 0 : (($c[$i][$j] - $cMin[$i]) / $diff);
            }
        }

        $b = array();
        for ($i = 0; $i < $itemRow; $i++) {
            $b[$i] = array();
            for ($j = 0; $j < $itemRow; $j++) {
                if ($i != $j) {
                    $b[$i][$j] = array();
                    for ($k = 0; $k < 6; $k++) {
                        $b[$i][$j][$k] = ($d[$k][$i] - $d[$k][$j]);
                    }
                }
            }
        }

        $x = array();
        for ($i = 0; $i < $itemRow; $i++) {
            $x[$i] = array();
            for ($j = 0; $j < $itemRow; $j++) {
                if ($i != $j) {
                    $x[$i][$j] = array();
                    $x[$i][$j][6] = 0; // Index 6 is used for preference aggregation sum
                    for ($k = 0; $k < 6; $k++) {
                        if ($b[$i][$j][$k] < 0) {
                            $x[$i][$j][$k] = 0;
                            $x[$i][$j][6] += $x[$i][$j][$k];
                        } else {
                            $x[$i][$j][$k] = $b[$i][$j][$k] * $entWeight[$k];
                            $x[$i][$j][6] += $x[$i][$j][$k];
                        }
                    }
                }
            }
        }

        $y = array();
        for ($i = 0; $i < $itemRow; $i++) {
            $y[$i] = 0;
            for ($j = 0; $j < $itemRow; $j++) {
                if ($i != $j) {
                    $y[$i] += $x[$i][$j][6];
                }
            }
        }

        $z = array();
        for ($i = 0; $i < $itemRow; $i++) {
            $z[$i] = 0;
            for ($j = 0; $j < $itemRow; $j++) {
                if ($i != $j) {
                    $z[$i] += $x[$j][$i][6];
                }
            }
        }

        $posFlow = array();
        $negFlow = array();
        $netFlow = array();
        for ($i = 0; $i < $itemRow; $i++) {
            $denom = ($itemRow - 1) ?: 1;
            $posFlow[$i] = (1 / $denom) * $y[$i];
            $negFlow[$i] = (1 / $denom) * $z[$i];
            $netFlow[$i] = $posFlow[$i] - $negFlow[$i];
        }

        $result = array($nama, $posFlow, $negFlow, $netFlow);
        $ordered_values = $result[3];
        rsort($ordered_values);
        $result[4] = $netFlow;
        for ($i = 0; $i < $itemRow; $i++) {
            for ($j = 0; $j < $itemRow; $j++) {
                if ($result[3][$i] === $ordered_values[$j]) {
                    $result[4][$i] = ($j + 1);
                    break;
                }
            }
        }

        return view("pages.ranking", [
            'title' => 'Hasil Kalkulasi PROMETHEE',
            'item' => $item,
            'c' => $c,
            'x' => $x,
            'y' => $y,
            'z' => $z,
            'result' => $result,
            'b' => $b,
            'd' => $d,
            'entWeight' => $entWeight,
            'nama' => $nama
        ]);
    }

    public function entropy()
    {
        $item = Skor::all();
        $c1Max = Skor::max('lama_kerja') ?: 1;
        $c2Max = Skor::max('prestasi_kerja') ?: 1;
        $c3Max = Skor::max('pendidikan') ?: 1;
        $c4Max = Skor::max('usia') ?: 1;
        $c5Max = Skor::max('wawancara') ?: 1;
        $c6Max = Skor::max('sikap_perilaku') ?: 1;

        $c1 = array();
        $c2 = array();
        $c3 = array();
        $c4 = array();
        $c5 = array();
        $c6 = array();
        $itemRow = $item->count();
        
        $eMax = ($itemRow > 1) ? log($itemRow) : 1;
        $k = 1 / $eMax;

        $i = 0;
        foreach ($item as $val) {
            $c1[$i] = $val->lama_kerja / $c1Max;
            $c2[$i] = $val->prestasi_kerja / $c2Max;
            $c3[$i] = $val->pendidikan / $c3Max;
            $c4[$i] = $val->usia / $c4Max;
            $c5[$i] = $val->wawancara / $c5Max;
            $c6[$i] = $val->sikap_perilaku / $c6Max;
            $i++;
        }

        $c = array($c1, $c2, $c3, $c4, $c5, $c6);

        $c1Sum = array_sum($c1) ?: 1;
        $c2Sum = array_sum($c2) ?: 1;
        $c3Sum = array_sum($c3) ?: 1;
        $c4Sum = array_sum($c4) ?: 1;
        $c5Sum = array_sum($c5) ?: 1;
        $c6Sum = array_sum($c6) ?: 1;

        $c1nor = array();
        $c2nor = array();
        $c3nor = array();
        $c4nor = array();
        $c5nor = array();
        $c6nor = array();

        for ($i = 0; $i < $itemRow; $i++) {
            $c1nor[$i] = $c1[$i] / $c1Sum;
            $c2nor[$i] = $c2[$i] / $c2Sum;
            $c3nor[$i] = $c3[$i] / $c3Sum;
            $c4nor[$i] = $c4[$i] / $c4Sum;
            $c5nor[$i] = $c5[$i] / $c5Sum;
            $c6nor[$i] = $c6[$i] / $c6Sum;
        }

        $cnor = array($c1nor, $c2nor, $c3nor, $c4nor, $c5nor, $c6nor);

        $c1tor = array();
        $c2tor = array();
        $c3tor = array();
        $c4tor = array();
        $c5tor = array();
        $c6tor = array();

        for ($i = 0; $i < $itemRow; $i++) {
            $c1tor[$i] = ($c1nor[$i] <= 0) ? 0 : ($c1nor[$i] * log($c1nor[$i]));
            $c2tor[$i] = ($c2nor[$i] <= 0) ? 0 : ($c2nor[$i] * log($c2nor[$i]));
            $c3tor[$i] = ($c3nor[$i] <= 0) ? 0 : ($c3nor[$i] * log($c3nor[$i]));
            $c4tor[$i] = ($c4nor[$i] <= 0) ? 0 : ($c4nor[$i] * log($c4nor[$i]));
            $c5tor[$i] = ($c5nor[$i] <= 0) ? 0 : ($c5nor[$i] * log($c5nor[$i]));
            $c6tor[$i] = ($c6nor[$i] <= 0) ? 0 : ($c6nor[$i] * log($c6nor[$i]));
        }

        $ctor = array($c1tor, $c2tor, $c3tor, $c4tor, $c5tor, $c6tor);

        $cSemi = array();
        $cSemi[0] = $k * array_sum($c1tor);
        $cSemi[1] = $k * array_sum($c2tor);
        $cSemi[2] = $k * array_sum($c3tor);
        $cSemi[3] = $k * array_sum($c4tor);
        $cSemi[4] = $k * array_sum($c5tor);
        $cSemi[5] = $k * array_sum($c6tor);

        $entWeight = array();
        $sumCSemi = array_sum($cSemi);
        $denom = 6 - $sumCSemi;
        if ($denom == 0) $denom = 1;
        for ($i = 0; $i < 6; $i++) {
            $entWeight[$i] = (1 / $denom) * (1 - $cSemi[$i]);
        }
        
        return $entWeight;
    }

    public function manualEntropy()
    {
        $item = Skor::all();
        $c1Max = Skor::max('lama_kerja') ?: 1;
        $c2Max = Skor::max('prestasi_kerja') ?: 1;
        $c3Max = Skor::max('pendidikan') ?: 1;
        $c4Max = Skor::max('usia') ?: 1;
        $c5Max = Skor::max('wawancara') ?: 1;
        $c6Max = Skor::max('sikap_perilaku') ?: 1;

        $c1 = array();
        $c2 = array();
        $c3 = array();
        $c4 = array();
        $c5 = array();
        $c6 = array();
        $itemRow = $item->count();
        
        $eMax = ($itemRow > 1) ? log($itemRow) : 1;
        $k = 1 / $eMax;

        $i = 0;
        foreach ($item as $val) {
            $c1[$i] = $val->lama_kerja / $c1Max;
            $c2[$i] = $val->prestasi_kerja / $c2Max;
            $c3[$i] = $val->pendidikan / $c3Max;
            $c4[$i] = $val->usia / $c4Max;
            $c5[$i] = $val->wawancara / $c5Max;
            $c6[$i] = $val->sikap_perilaku / $c6Max;
            $i++;
        }

        $c = array($c1, $c2, $c3, $c4, $c5, $c6);

        $c1Sum = array_sum($c1) ?: 1;
        $c2Sum = array_sum($c2) ?: 1;
        $c3Sum = array_sum($c3) ?: 1;
        $c4Sum = array_sum($c4) ?: 1;
        $c5Sum = array_sum($c5) ?: 1;
        $c6Sum = array_sum($c6) ?: 1;

        $c1nor = array();
        $c2nor = array();
        $c3nor = array();
        $c4nor = array();
        $c5nor = array();
        $c6nor = array();

        for ($i = 0; $i < $itemRow; $i++) {
            $c1nor[$i] = $c1[$i] / $c1Sum;
            $c2nor[$i] = $c2[$i] / $c2Sum;
            $c3nor[$i] = $c3[$i] / $c3Sum;
            $c4nor[$i] = $c4[$i] / $c4Sum;
            $c5nor[$i] = $c5[$i] / $c5Sum;
            $c6nor[$i] = $c6[$i] / $c6Sum;
        }

        $cnor = array($c1nor, $c2nor, $c3nor, $c4nor, $c5nor, $c6nor);

        $c1tor = array();
        $c2tor = array();
        $c3tor = array();
        $c4tor = array();
        $c5tor = array();
        $c6tor = array();

        for ($i = 0; $i < $itemRow; $i++) {
            $c1tor[$i] = ($c1nor[$i] <= 0) ? 0 : ($c1nor[$i] * log($c1nor[$i]));
            $c2tor[$i] = ($c2nor[$i] <= 0) ? 0 : ($c2nor[$i] * log($c2nor[$i]));
            $c3tor[$i] = ($c3nor[$i] <= 0) ? 0 : ($c3nor[$i] * log($c3nor[$i]));
            $c4tor[$i] = ($c4nor[$i] <= 0) ? 0 : ($c4nor[$i] * log($c4nor[$i]));
            $c5tor[$i] = ($c5nor[$i] <= 0) ? 0 : ($c5nor[$i] * log($c5nor[$i]));
            $c6tor[$i] = ($c6nor[$i] <= 0) ? 0 : ($c6nor[$i] * log($c6nor[$i]));
        }

        $ctor = array($c1tor, $c2tor, $c3tor, $c4tor, $c5tor, $c6tor);

        $cSemi = array();
        $cSemi[0] = $k * array_sum($c1tor);
        $cSemi[1] = $k * array_sum($c2tor);
        $cSemi[2] = $k * array_sum($c3tor);
        $cSemi[3] = $k * array_sum($c4tor);
        $cSemi[4] = $k * array_sum($c5tor);
        $cSemi[5] = $k * array_sum($c6tor);

        $entWeight = array();
        $sumCSemi = array_sum($cSemi);
        $denom = 6 - $sumCSemi;
        if ($denom == 0) $denom = 1;
        for ($i = 0; $i < 6; $i++) {
            $entWeight[$i] = (1 / $denom) * (1 - $cSemi[$i]);
        }

        return view("pages.entropy", [
            'title' => 'Tahapan Entropy',
            'item' => $item,
            'c' => $c,
            'cnor' => $cnor,
            'ctor' => $ctor,
            'entWeight' => $entWeight
        ]);
    }
}
