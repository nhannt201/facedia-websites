<!-- FAQ Section -->
<section class="py-20 bg-white">
    <div class="mx-auto px-4 sm:px-8 md:px-16 lg:px-24 xl:px-32 2xl:px-40 max-w-none">
        <div class="text-center mb-16">
            <h2 class="text-4xl lg:text-5xl font-bold mb-6 bg-gradient-to-r from-pink-500 to-blue-500 bg-clip-text text-transparent">
                <?php echo $lang['faqTitle']; ?>
            </h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                <?php echo $lang['faqSubtitle']; ?>
            </p>
        </div>        
        <div class="max-w-4xl mx-auto">
            <div class="space-y-6">
                <!-- FAQ 1 -->
                <div class="bg-gray-50 rounded-xl p-6 hover:bg-gray-100 transition-colors">
                    <button class="w-full text-left flex justify-between items-center focus:outline-none" onclick="toggleFaq(1)">
                        <h3 class="text-xl font-semibold text-gray-800"><?php echo $lang['faq1Question']; ?></h3>
                        <i data-lucide="chevron-down" class="w-6 h-6 text-gray-500 transform transition-transform" id="faq-icon-1"></i>
                    </button>
                    <div class="mt-4 text-gray-600 hidden" id="faq-answer-1">
                        <p><?php echo $lang['faq1Answer']; ?></p>
                    </div>
                </div>
                
                <!-- FAQ 2 -->
                <div class="bg-gray-50 rounded-xl p-6 hover:bg-gray-100 transition-colors">
                    <button class="w-full text-left flex justify-between items-center focus:outline-none" onclick="toggleFaq(2)">
                        <h3 class="text-xl font-semibold text-gray-800"><?php echo $lang['faq2Question']; ?></h3>
                        <i data-lucide="chevron-down" class="w-6 h-6 text-gray-500 transform transition-transform" id="faq-icon-2"></i>
                    </button>
                    <div class="mt-4 text-gray-600 hidden" id="faq-answer-2">
                        <p><?php echo $lang['faq2Answer']; ?></p>
                    </div>
                </div>
                
                <!-- FAQ 3 -->
                <div class="bg-gray-50 rounded-xl p-6 hover:bg-gray-100 transition-colors">
                    <button class="w-full text-left flex justify-between items-center focus:outline-none" onclick="toggleFaq(3)">
                        <h3 class="text-xl font-semibold text-gray-800"><?php echo $lang['faq3Question']; ?></h3>
                        <i data-lucide="chevron-down" class="w-6 h-6 text-gray-500 transform transition-transform" id="faq-icon-3"></i>
                    </button>
                    <div class="mt-4 text-gray-600 hidden" id="faq-answer-3">
                        <p><?php echo $lang['faq3Answer']; ?></p>
                    </div>
                </div>
                
                <!-- FAQ 4 -->
                <div class="bg-gray-50 rounded-xl p-6 hover:bg-gray-100 transition-colors">
                    <button class="w-full text-left flex justify-between items-center focus:outline-none" onclick="toggleFaq(4)">
                        <h3 class="text-xl font-semibold text-gray-800"><?php echo $lang['faq4Question']; ?></h3>
                        <i data-lucide="chevron-down" class="w-6 h-6 text-gray-500 transform transition-transform" id="faq-icon-4"></i>
                    </button>
                    <div class="mt-4 text-gray-600 hidden" id="faq-answer-4">
                        <p><?php echo $lang['faq4Answer']; ?></p>
                    </div>
                </div>
                
                <!-- FAQ 5 -->
                <div class="bg-gray-50 rounded-xl p-6 hover:bg-gray-100 transition-colors">
                    <button class="w-full text-left flex justify-between items-center focus:outline-none" onclick="toggleFaq(5)">
                        <h3 class="text-xl font-semibold text-gray-800"><?php echo $lang['faq5Question']; ?></h3>
                        <i data-lucide="chevron-down" class="w-6 h-6 text-gray-500 transform transition-transform" id="faq-icon-5"></i>
                    </button>
                    <div class="mt-4 text-gray-600 hidden" id="faq-answer-5">
                        <p><?php echo $lang['faq5Answer']; ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
