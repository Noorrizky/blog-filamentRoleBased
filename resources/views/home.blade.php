<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'DevBlog') }}</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Space Grotesk Font for a punchy, technical editorial look -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Space Grotesk', sans-serif;
        }
    </style>
</head>

<body
    class="bg-[#F4F4F0] text-neutral-900 antialiased flex flex-col min-h-screen selection:bg-neutral-900 selection:text-white">

    <!-- Raw Hard-Border Navbar -->
    <nav class="bg-white border-b-4 border-neutral-900 sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center space-x-4">
                    <!-- Square rigid brand box -->
                    <div
                        class="h-8 w-8 bg-neutral-900 flex items-center justify-center text-white font-bold text-sm tracking-tighter">
                        N//
                    </div>
                    <a href="/"
                        class="text-lg font-bold tracking-tight text-neutral-900 hover:underline decoration-2">
                        {{ config('app.name', 'DevBlog') }}
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Workspace -->
    <main class="flex-grow max-w-6xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-12">

        @if ($posts->isNotEmpty())
            @php
                $isFirstPage = $posts->onFirstPage();
                $featured = $isFirstPage ? $posts->first() : null;
                $gridPosts = $isFirstPage ? $posts->skip(1) : $posts;
            @endphp

            <!-- ================= ANTI-MAINSTREAM HERO BANNER ================= -->
            @if ($featured)
                <section class="mb-16">
                    <!-- The card uses a thick black border and a solid hard shadow offset instead of a soft blur -->
                    <div
                        class="relative bg-white border-4 border-neutral-900 p-8 lg:p-10 shadow-[6px_6px_0px_0px_#191919]">
                        <div
                            class="flex flex-col md:flex-row md:items-center md:justify-between border-b-2 border-neutral-900 pb-4 mb-6">
                            <span
                                class="bg-neutral-900 text-white font-bold text-[10px] uppercase tracking-widest px-2.5 py-1">
                                Featured Entry
                            </span>
                            <time datetime="{{ $featured->created_at }}"
                                class="text-xs font-bold tracking-wider uppercase text-neutral-400 mt-2 md:mt-0">
                                // {{ $featured->created_at->format('F d, Y') }}
                            </time>
                        </div>

                        <h1
                            class="text-2xl sm:text-4xl font-bold tracking-tight text-neutral-900 hover:underline decoration-4">
                            <a href="/posts/{{ $featured->id }}">{{ $featured->title }}</a>
                        </h1>

                        {{-- <p class="mt-4 text-neutral-600 text-sm md:text-base leading-relaxed max-w-4xl">
                            {{ str($featured->content)->stripTags() }}
                        </p> --}}

                        <div
                            class="mt-8 pt-6 border-t-2 border-dashed border-neutral-200 flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <div
                                    class="h-7 w-7 bg-neutral-100 border border-neutral-900 text-neutral-900 font-bold flex items-center justify-center text-xs uppercase">
                                    {{ substr($featured->author?->name ?? 'A', 0, 1) }}
                                </div>
                                <span class="text-xs font-bold uppercase tracking-wider text-neutral-700">
                                    BY {{ $featured->author?->name ?? 'Anonymous' }}
                                </span>
                            </div>

                            <!-- Industrial styled action tab -->
                            <a href="/posts/{{ $featured->id }}"
                                class="inline-flex items-center justify-center font-bold text-xs uppercase tracking-wider bg-neutral-900 text-white px-5 h-9 border-2 border-neutral-900 hover:bg-white hover:text-neutral-900 transition-colors duration-150">
                                Read Entry &nbsp;&crarr;
                            </a>
                        </div>
                    </div>
                </section>
            @endif

            <!-- ================= ASYMMETRICAL RAW GRID ================= -->
            <section>
                <div class="mb-8">
                    <h2 class="text-xs font-bold tracking-widest text-neutral-400 uppercase">
                        Index / {{ $isFirstPage ? 'Recent Articles' : 'Archive Data' }}
                    </h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @forelse($gridPosts as $post)
                        <!-- Mechanical interaction: Hovering causes the card to visually "press down" onto its own hard shadow -->
                        <article
                            class="bg-white border-2 border-neutral-900 flex flex-col justify-between shadow-[4px_4px_0px_0px_#171717] hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_0px_#171717] transition-all duration-150">
                            <div class="p-6">
                                <div class="text-xs font-bold tracking-wider text-neutral-400 mb-3 uppercase">
                                    // {{ $post->created_at->format('M d, Y') }}
                                </div>

                                <h3
                                    class="text-lg font-bold text-neutral-900 hover:underline decoration-2 leading-snug">
                                    <a href="/posts/{{ $post->id }}">{{ $post->title }}</a>
                                </h3>

                                <p class="mt-3 text-xs text-neutral-500 leading-relaxed line-clamp-3">
                                    {{ str($post->content)->stripTags() }}
                                </p>
                            </div>

                            <div class="p-6 pt-0">
                                <div class="pt-4 border-t border-neutral-900 flex items-center justify-between">
                                    <div class="flex items-center space-x-2">
                                        <div class="text-[10px] font-bold uppercase text-neutral-400">
                                            Auth: <span
                                                class="text-neutral-800">{{ $post->author?->name ?? 'Anon' }}</span>
                                        </div>
                                    </div>

                                    <a href="/posts/{{ $post->id }}"
                                        class="inline-flex h-7 px-3 items-center justify-center border border-neutral-900 text-[10px] font-bold uppercase tracking-wider hover:bg-neutral-900 hover:text-white transition-colors duration-150">
                                        Open
                                    </a>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div
                            class="col-span-full text-center py-12 border-2 border-dashed border-neutral-300 text-neutral-400 text-xs font-medium">
                            End of available indexes.
                        </div>
                    @endforelse
                </div>
            </section>

            <!-- ================= BRUTALIST PAGINATION CONTROL OVERRIDES ================= -->
            <div class="mt-16 border-t-2 border-neutral-900 pt-8">
                {{ $posts->links() }}
            </div>
        @else
            <!-- Global Entire Blog Empty State Fallback -->
            <div
                class="text-center py-20 bg-white border-4 border-neutral-900 max-w-md mx-auto shadow-[4px_4px_0px_0px_#171717]">
                <h3 class="text-sm font-bold uppercase tracking-wider text-neutral-900">Database Empty</h3>
                <p class="mt-2 text-xs text-neutral-500 px-6">Zero public objects discovered on host router. Populate
                    inputs via administrative node.</p>
            </div>
        @endif

    </main>

    <!-- Raw Border Site Footer -->
    <footer class="bg-white border-t-4 border-neutral-900 mt-auto py-6">
        <div
            class="max-w-6xl mx-auto px-4 flex flex-col sm:flex-row justify-between items-center text-xs font-bold uppercase tracking-wider text-neutral-400 space-y-2 sm:space-y-0">
            <p class="text-neutral-800">&copy; {{ date('Y') }} {{ config('app.name') }}</p>
            <p>System Operating Nominal // Public Node</p>
        </div>
    </footer>

</body>

</html>
