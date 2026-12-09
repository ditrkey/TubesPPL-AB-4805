<x-app-layout>
    <article class="max-w-3xl mx-auto p-6">
        <h1 class="text-2xl font-bold">{{ $article->title }}</h1>
        <p class="mt-2 text-sm text-gray-500">{{ ucfirst($article->category) }}</p>
        <div class="mt-6 prose max-w-none">{{ $article->content }}</div>
    </article>
</x-app-layout>
