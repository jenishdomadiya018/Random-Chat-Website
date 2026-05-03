<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Privacy Policy') }}
        </h2>
    </x-slot>

    <div class="h-full overflow-y-auto bg-slate-50 p-6 sm:p-12">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white shadow-sm sm:rounded-2xl border border-slate-200">
                <div class="p-8 sm:p-14 text-slate-700 leading-relaxed text-[17px]">
                    <h3 class="text-3xl font-extrabold text-slate-900 mb-6 tracking-tight">Privacy Policy</h3>
                    
                    <p class="mb-6 text-sm text-slate-500 font-medium">Last Updated: {{ date('F j, Y') }}</p>

                    <p class="mb-5">
                        Welcome to our Random Chat Application. Your privacy is critically important to us. We have a few fundamental principles when it comes to your personal information:
                    </p>

                    <ul class="list-disc pl-6 mb-8 space-y-3 marker:text-indigo-500">
                        <li>We are thoughtful about the personal information we ask you to provide and the personal information that we collect about you through the operation of our services.</li>
                        <li>We store personal information for only as long as we have a reason to keep it.</li>
                        <li>We aim for full transparency on how we gather, use, and share your personal information.</li>
                        <li>We help protect you from overreaching government demands for your personal information.</li>
                    </ul>

                    <h4 class="text-xl font-bold text-slate-900 mt-10 mb-4">1. Information We Collect</h4>
                    <p class="mb-5">
                        We only collect information about you if we have a reason to do so—for example, to provide our Services, to communicate with you, or to make our Services better.
                    </p>

                    <h4 class="text-xl font-bold text-slate-900 mt-10 mb-4">2. How We Use Information</h4>
                    <p class="mb-4">
                        We use information about you for the purposes listed below:
                    </p>
                    <ul class="list-disc pl-6 mb-8 space-y-3 marker:text-indigo-500">
                        <li>To provide our Services.</li>
                        <li>To further develop and improve our Services.</li>
                        <li>To monitor and analyze trends and better understand how users interact with our Services.</li>
                    </ul>

                    <p class="mt-12 text-sm text-slate-400 font-medium">
                        This is a placeholder Privacy Policy page for demonstration purposes.
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
