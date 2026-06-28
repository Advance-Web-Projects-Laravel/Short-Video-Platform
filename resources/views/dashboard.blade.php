<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto">

            <div class=" bg black p-6 rounded-lg shadow">

                <h1 class="text-2xl font-bold mb-6">
                    🎬 لوحة التحكم
                </h1>

                <div class="flex gap-4">

                    <a href="/videos"
                       class="bg-gray-500 text-black px-4 py-2 rounded">
                        مشاهدة الفيديوهات
                    </a>

                    <a href="/upload"
                       class="bg-gray-500 text-black px-4 py-2 rounded">
                        رفع فيديو
                    </a>

                    <a href="/"
                       class="bg-gray-500 text-black px-4 py-2 rounded">
                        الصفحة الرئيسية
                    </a>

                </div>

            </div>

        </div>
    </div>
</x-app-layout>