<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $post->title }} — {{ config('app.name', 'DevBlog') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Space Grotesk', sans-serif; }
    </style>
</head>
<body class="bg-[#F4F4F0] text-neutral-900 antialiased flex flex-col min-h-screen selection:bg-neutral-900 selection:text-white">

    <nav class="bg-white border-b-4 border-neutral-900 sticky top-0 z-50">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center space-x-4">
                    <div class="h-8 w-8 bg-neutral-900 flex items-center justify-center text-white font-bold text-sm tracking-tighter">
                        N//
                    </div>
                    <a href="/" class="text-lg font-bold tracking-tight text-neutral-900 hover:underline decoration-2">
                        {{ config('app.name', 'DevBlog') }}
                    </a>
                </div>
                <div>
                    <a href="/" class="text-xs font-bold uppercase tracking-wider text-neutral-900 bg-white border-2 border-neutral-900 px-3 py-1.5 shadow-[2px_2px_0px_0px_#171717] hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-none transition-all duration-150">
                        &larr; Feed
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-grow max-w-3xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-12">
        
        <div class="mb-10">
            <a href="/" class="inline-flex items-center text-xs font-bold uppercase tracking-wider text-neutral-500 hover:text-neutral-900 transition-colors duration-150 group">
                <svg class="w-3.5 h-3.5 mr-2 transform group-hover:-translate-x-0.5 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"></path>
                </svg>
                Return to active indexes
            </a>
        </div>

        <article class="bg-white border-4 border-neutral-900 p-8 sm:p-10 shadow-[6px_6px_0px_0px_#191919]">
            
            <header class="mb-10">
                <div class="text-xs font-bold tracking-wider text-neutral-400 uppercase mb-4">
                    // {{ $post->created_at->format('F d, Y') }}
                </div>

                <h1 class="text-2xl sm:text-4xl font-bold tracking-tight text-neutral-900 leading-tight">
                    {{ $post->title }}
                </h1>

                <div class="mt-8 flex items-center space-x-4 border-y-2 border-neutral-900 py-4">
                    <div class="h-8 w-8 bg-neutral-100 border border-neutral-900 text-neutral-900 font-bold flex items-center justify-center text-xs uppercase">
                        {{ substr($post->author?->name ?? 'A', 0, 1) }}
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-neutral-900">
                            AUTH: <span class="text-neutral-700 font-medium">{{ $post->author?->name ?? 'Anonymous' }}</span>
                        </p>
                        <p class="text-[10px] font-bold text-neutral-400 uppercase tracking-widest mt-0.5">Node Contributor</p>
                    </div>
                </div>
            </header>

            <div class="text-neutral-800 text-base sm:text-lg leading-relaxed space-y-6 whitespace-pre-line tracking-normal">
                {{ $post->content }}
            </div>
        </article>

    </main>

    <footer class="bg-white border-t-4 border-neutral-900 mt-24 py-6">
        <div class="max-w-3xl mx-auto px-4 flex flex-col sm:flex-row justify-between items-center text-xs font-bold uppercase tracking-wider text-neutral-400 space-y-2 sm:space-y-0">
            <p class="text-neutral-800">&copy; {{ date('Y') }} {{ config('app.name') }}</p>
            <p>System Operating Nominal // Single Node View</p>
        </div>
    </footer>

</body>
</html>