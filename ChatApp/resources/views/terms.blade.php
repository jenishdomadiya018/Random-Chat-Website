<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Terms & Conditions') }}
        </h2>
    </x-slot>

    <div class="h-full overflow-y-auto bg-slate-50 p-6 sm:p-12">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white shadow-sm sm:rounded-2xl border border-slate-200">
                <div class="p-8 sm:p-14 text-slate-700 leading-relaxed text-[17px]">
                    <h3 class="text-3xl font-extrabold text-slate-900 mb-6 tracking-tight">Terms and Conditions</h3>
                    
                    <p class="mb-6 text-sm text-slate-500 font-medium">Last Updated: {{ date('F j, Y') }}</p>

                    <p class="mb-5">
                        Please read these terms and conditions carefully before using Our Service.
                    </p>

                    <h4 class="text-xl font-bold text-slate-900 mt-10 mb-4">1. Acceptance of Terms</h4>
                    <p class="mb-5">
                        By accessing or using the Service you agree to be bound by these Terms. If you disagree with any part of the terms then you may not access the Service.
                    </p>

                    <h4 class="text-xl font-bold text-slate-900 mt-10 mb-4">2. User Conduct</h4>
                    <p class="mb-5">
                        You agree not to use the Random Chat Application for any unlawful purpose or in any way that interrupts, damages, impairs or renders the service less efficient. You understand that our platform connects you randomly with other users and you are solely responsible for your interactions.
                    </p>

                    <h4 class="text-xl font-bold text-slate-900 mt-10 mb-4">3. Content</h4>
                    <p class="mb-5">
                        Our Service allows you to post, link, store, share and otherwise make available certain information, text, graphics, videos, or other material. You are responsible for the legal implications of sharing such content.
                    </p>

                    <h4 class="text-xl font-bold text-slate-900 mt-10 mb-4">4. Termination</h4>
                    <p class="mb-5">
                        We may terminate or suspend access to our Service immediately, without prior notice or liability, for any reason whatsoever, including without limitation if you breach the Terms.
                    </p>

                    <p class="mt-12 text-sm text-slate-400 font-medium">
                        This is a placeholder Terms & Conditions page for demonstration purposes.
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
