<!-- Screenshots Gallery -->
<section class="py-20 bg-gradient-to-br from-gray-50 to-blue-50">
    <div class="mx-auto px-4 sm:px-8 md:px-16 lg:px-24 xl:px-32 2xl:px-40 max-w-none">
        <div class="text-center mb-16">
            <h2 class="text-4xl lg:text-5xl font-bold mb-6 bg-gradient-to-r from-pink-500 to-blue-500 bg-clip-text text-transparent">
                <?php echo $lang['screenshotsTitle']; ?>
            </h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                <?php echo $lang['screenshotsSubtitle']; ?>
            </p>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            <?php
            $screenshots = [
                'Screenshot_1739807063.png',
                'Screenshot_1739807087.png',
                'image.png',
                'image2.png',
                'image3.png',
                '08415f8c0815b74bee0417.jpg',
                '182915c2425bfd05a44a14.jpg',
                '4dac9f48c8d1778f2ec011.jpg',
                'b8173b256fbcd0e289ad18.jpg',
                'bc752c997b00c45e9d1113.jpg',
                'bd16fbc3ac5a13044a4b15.jpg',
                'daad994fced6718828c712.jpg',
                'f55cc19c9605295b701416.jpg'
            ];
            
            foreach ($screenshots as $index => $screenshot) {
                $imagePath = "assets/images/en/{$screenshot}";
                if (file_exists($imagePath)) {
                    echo '<div class="group cursor-pointer transform hover:scale-105 transition-all duration-300" onclick="openLightbox(' . $index . ')">';
                    echo '<div class="bg-white p-2 rounded-xl shadow-lg hover:shadow-2xl transition-shadow">';
                    echo '<img src="/assets/images/en/' . $screenshot . '" alt="FaceDia Screenshot" class="w-full h-64 object-cover rounded-lg">';
                    echo '</div>';
                    echo '</div>';
                }
            }
            ?>
        </div>
    </div>
</section>
