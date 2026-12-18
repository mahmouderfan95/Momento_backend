<?php
namespace Database\Seeders;

use App\Models\Attribute;
use App\Models\AttributeOption;
use Illuminate\Database\Seeder;

class ColorOptionsSeeder extends Seeder
{
    private const COLOR_ATTRIBUTE_ID = 4;

    public function run(): void
    {
        $attribute = Attribute::query()->find(self::COLOR_ATTRIBUTE_ID);

        if (! $attribute) {
            $this->command->error('الـ attribute رقم ' . self::COLOR_ATTRIBUTE_ID . ' غير موجود');

            return;
        }

        if ($attribute->type !== 'color') {
            $attribute->update(['type' => 'color']);
        }

        foreach ($this->colors() as [$ar, $en, $hex]) {
            AttributeOption::updateOrCreate(
                [
                    'attribute_id' => self::COLOR_ATTRIBUTE_ID,
                    'value'        => $hex,
                ],
                [
                    'name'   => ['ar' => $ar, 'en' => $en],
                    'status' => 'active',
                ]
            );
        }

        $this->command->info(count($this->colors()) . ' لون تم إدخالهم');
    }

    /** @return array<int, array{0:string,1:string,2:string}>  */
    private function colors(): array
    {
        return [
            ['أبيض', 'White', '#FFFFFF'],
            ['أسود', 'Black', '#000000'],
            ['رمادي', 'Gray', '#808080'],
            ['رمادي فاتح', 'Light Gray', '#D3D3D3'],
            ['رمادي غامق', 'Dark Gray', '#404040'],
            ['فضي', 'Silver', '#C0C0C0'],

            ['أحمر', 'Red', '#FF0000'],
            ['أحمر غامق', 'Dark Red', '#8B0000'],
            ['عنابي', 'Burgundy', '#800020'],
            ['طوبي', 'Brick Red', '#B22222'],
            ['وردي', 'Pink', '#FFC0CB'],
            ['وردي غامق', 'Hot Pink', '#FF69B4'],
            ['فوشيا', 'Fuchsia', '#FF00FF'],
            ['مرجاني', 'Coral', '#FF7F50'],
            ['سالمون', 'Salmon', '#FA8072'],
            ['وردي باهت', 'Blush', '#DE5D83'],

            ['برتقالي', 'Orange', '#FFA500'],
            ['برتقالي غامق', 'Dark Orange', '#FF8C00'],
            ['أصفر', 'Yellow', '#FFFF00'],
            ['أصفر خردلي', 'Mustard', '#E1AD01'],
            ['ذهبي', 'Gold', '#FFD700'],
            ['ليموني', 'Lemon', '#FFF44F'],

            ['أخضر', 'Green', '#008000'],
            ['أخضر فاتح', 'Light Green', '#90EE90'],
            ['أخضر غامق', 'Dark Green', '#006400'],
            ['زيتي', 'Olive', '#808000'],
            ['أخضر نعناعي', 'Mint', '#98FF98'],
            ['أخضر زمردي', 'Emerald', '#50C878'],
            ['أخضر عسكري', 'Army Green', '#4B5320'],
            ['أخضر ليموني', 'Lime', '#32CD32'],
            ['أخضر مائي', 'Sea Green', '#2E8B57'],

            // أزرق
            ['أزرق', 'Blue', '#0000FF'],
            ['أزرق فاتح', 'Light Blue', '#ADD8E6'],
            ['أزرق سماوي', 'Sky Blue', '#87CEEB'],
            ['كحلي', 'Navy', '#000080'],
            ['أزرق ملكي', 'Royal Blue', '#4169E1'],
            ['تركوازي', 'Turquoise', '#40E0D0'],
            ['سماوي', 'Cyan', '#00FFFF'],
            ['أزرق جينز', 'Denim Blue', '#1560BD'],
            ['أزرق بترولي', 'Petrol Blue', '#005F6A'],
            ['أزرق ثلجي', 'Ice Blue', '#B0E0E6'],

            // بنفسجي
            ['بنفسجي', 'Purple', '#800080'],
            ['بنفسجي فاتح', 'Lavender', '#E6E6FA'],
            ['موف', 'Mauve', '#E0B0FF'],
            ['بنفسجي غامق', 'Dark Purple', '#4B0082'],
            ['ليلكي', 'Lilac', '#C8A2C8'],
            ['برقوقي', 'Plum', '#8E4585'],

            // بني وبيج
            ['بني', 'Brown', '#8B4513'],
            ['بني فاتح', 'Light Brown', '#C4A484'],
            ['بني غامق', 'Dark Brown', '#3B2F2F'],
            ['بيج', 'Beige', '#F5F5DC'],
            ['كريمي', 'Cream', '#FFFDD0'],
            ['عاجي', 'Ivory', '#FFFFF0'],
            ['خاكي', 'Khaki', '#C3B091'],
            ['جملي', 'Camel', '#C19A6B'],
            ['شيكولاتة', 'Chocolate', '#7B3F00'],
            ['قهوة', 'Coffee', '#6F4E37'],
            ['رملي', 'Sand', '#C2B280'],
            ['نحاسي', 'Copper', '#B87333'],
            ['برونزي', 'Bronze', '#CD7F32'],
            ['تان', 'Tan', '#D2B48C'],
        ];
    }
}
