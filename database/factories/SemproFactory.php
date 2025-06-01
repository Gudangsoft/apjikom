<?php

namespace Database\Factories;

use App\Enum\SemproJenis;
use App\Facades\Utils;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Sempro>
 */
class SemproFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $defaultid = Str::ulid();

        $format = 'd-m-Y';

        $startDate =fake()->dateTimeBetween('now','+1 month')->format($format);
        $endDate = fake()->dateTimeBetween('now','+1 month')->format($format);

        $member = fake()->numberBetween(1000,1000000);
        $non_member = fake()->numberBetween(1000,1000000);

        if(Carbon::createFromFormat($format,$startDate)->greaterThan(Carbon::createFromFormat($format,$endDate)))
        {
            [$startDate,$endDate] = [$endDate,$startDate];
        }

        if($member>$non_member)
        {
            [$member,$non_member]=[$non_member,$member];
        }

        $jenis = SemproJenis::cases()[array_rand(SemproJenis::cases())]->value;

        return [
            'kode'=>Utils::codeGenerator('SM'),
            'judul'=>fake()->sentence(),
            'asosiasi_id'=>$defaultid,
            'jenis'=>$jenis,
            'tgl_buka'=>$startDate,
            'tgl_selesai'=>$endDate,
            'member'=>$member,
            'non_member'=>$non_member
        ];
    }
}
