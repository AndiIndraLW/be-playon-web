<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\HomepageSetting;
use App\Models\Project;
use Illuminate\Http\JsonResponse;

class HomepageSettingController extends Controller
{
    public function index(): JsonResponse
    {
        $setting = $this->latestSetting();
        $highlights = Project::highlighted()
            ->limit(6)
            ->get();

        $settingData = $setting ? $setting->toArray() : [];
        $settingData['highlights'] = $highlights;

        return response()->json([
            'data' => $settingData,
            'highlights' => $highlights,
        ]);
    }

    public function problemFrame(): JsonResponse
    {
        $setting = $this->latestSetting();

        $title = $setting?->problem_frame_title ?? 'Problem Frame';
        $text1 = $setting?->problem_frame_text_1;
        $text2 = $setting?->problem_frame_text_2;

        return response()->json([
            'data' => [
                'title' => $title,
                'text_1' => $text1,
                'text_2' => $text2,
                'problem_frame_title' => $title,
                'problem_frame_text' => $text1,
                'problem_frame_text_1' => $text1,
                'problem_frame_text_2' => $text2,
            ],
        ]);
    }

    public function whyPlayOn(): JsonResponse
    {
        $setting = $this->latestSetting();

        $title = $setting?->why_playon_title ?? 'Kenapa Play-On';
        $items = $setting?->why_playon_items ?? [
            [
                'setup' => 'EO konvensional berhenti di hari-H.',
                'punchline' => 'Kami tidak.',
            ],
            [
                'setup' => 'Social media agency generik kerjakan semua jenis brand.',
                'punchline' => 'Kami cuma satu hal — EVENT— dan mendalaminya habis-habisan.',
            ],
            [
                'setup' => 'Talent agency mem-booking.',
                'punchline' => 'Kami membangun ekosistem yang jadi aset brand jangka panjang.',
            ],
        ];

        return response()->json([
            'data' => [
                'title' => $title,
                'why_playon_title' => $title,
                'items' => $items,
                'why_playon_items' => $items,
            ],
        ]);
    }

    private function latestSetting(): ?HomepageSetting
    {
        return HomepageSetting::query()
            ->latest('updated_at')
            ->latest('id')
            ->first();
    }
}
