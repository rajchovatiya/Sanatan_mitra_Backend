@extends('admin.layout')
@section('title', 'Posters')
@section('content')
    <style>
        .view-switch { display: flex; gap: 6px; align-items: center; margin: 10px 0; }
        .view-switch a { padding: 5px 14px; border-radius: 999px; background: #fff; border: 1px solid var(--line); text-decoration: none; color: var(--muted); }
        .view-switch a.active { background: var(--saffron); color: #fff; border-color: var(--saffron); }
        .grid.posters { grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 10px; }
        .grid.posters .tile { padding: 8px; gap: 4px; font-size: 13px; }
        .grid.posters .tile img, .poster-list img.zoom { cursor: zoom-in; }
        .badge-all { display: inline-block; padding: 1px 7px; border-radius: 999px; font-size: 11px; font-weight: 700; background: #fde7e7; color: #b3261e; }
        .tile .badge-all { position: absolute; top: 14px; right: 14px; }
        .poster-list img.zoom { width: 64px; height: 64px; object-fit: cover; border-radius: 8px; }
        .poster-list td { vertical-align: middle; }
        #zoom { position: fixed; inset: 0; z-index: 100; display: none; align-items: center; justify-content: center; background: rgba(0,0,0,.85); cursor: zoom-out; }
        #zoom.open { display: flex; }
        #zoom img { max-width: 94vw; max-height: 86vh; border-radius: 10px; box-shadow: 0 10px 40px rgba(0,0,0,.5); }
        #zoom .cap { position: absolute; bottom: 18px; left: 0; right: 0; text-align: center; color: #fff; font-weight: 600; }
        #zoom .nav { position: absolute; top: 50%; transform: translateY(-50%); background: rgba(255,255,255,.15); color: #fff; border: 0; font-size: 34px; width: 52px; height: 52px; border-radius: 50%; cursor: pointer; }
        #zoom .prev { left: 18px; } #zoom .next { right: 18px; }
    </style>

    <div class="head">
        <h1>Posters</h1>
        <span>
            <a class="btn" href="{{ route('admin.posters.bulk', ['category' => $category]) }}">+ Upload many (up to 10)</a>
            <a class="btn" href="{{ route('admin.posters.create') }}">+ Upload poster</a>
        </span>
    </div>
    @include('admin.partials.category-filter', ['route' => 'admin.posters.index'])

    <div class="view-switch">
        <a href="{{ request()->fullUrlWithQuery(['view' => 'grid', 'page' => null]) }}" @class(['active' => $view === 'grid'])>▦ Grid</a>
        <a href="{{ request()->fullUrlWithQuery(['view' => 'list', 'page' => null]) }}" @class(['active' => $view === 'list'])>☰ List</a>
        <span class="muted">{{ $posters->total() }} posters · 100 a page · click a picture to zoom</span>
    </div>

    @php
        $days = [1 => 'Mon', 2 => 'Tue', 3 => 'Wed', 4 => 'Thu', 5 => 'Fri', 6 => 'Sat', 7 => 'Sun'];
        $when = function ($p) use ($days) {
            $out = [];
            if ($p->today_on) $out[] = '📅 '.$p->today_on->format('d M Y');
            if ($p->weekdays) $out[] = '🔄 '.collect($p->weekdays)->map(fn ($d) => $days[(int) $d] ?? $d)->join(', ');
            return $out ? implode(' · ', $out) : '☀️ Any day';
        };
    @endphp

    @if ($view === 'list')
        <table class="poster-list">
            <thead><tr><th></th><th>Title</th><th>Category</th><th>When</th><th>In "All"</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse ($posters as $p)
                <tr @class(['is-hidden' => ! $p->is_active])>
                    <td><img class="zoom" src="{{ \App\Support\Media::url($p->image_path) }}" alt="" loading="lazy" data-title="{{ $p->title['en'] ?? '' }}"></td>
                    <td>{{ $p->title['en'] ?? '' }}</td>
                    <td>{{ $p->category->name['en'] ?? '' }}</td>
                    <td><small>{{ $when($p) }}</small></td>
                    <td>
                        <form method="post" action="{{ route('admin.posters.in-all', $p) }}">
                            @csrf @method('PATCH')
                            <button class="link">{!! $p->in_all ? '<span class="on">Yes</span>' : '<span class="off">No</span>' !!}</button>
                        </form>
                    </td>
                    <td>{!! $p->is_active ? '<span class="on">Shown</span>' : '<span class="off">Hidden</span>' !!}</td>
                    <td class="actions">
                        <a href="{{ route('admin.posters.edit', $p) }}">Edit</a>
                        <form method="post" action="{{ route('admin.posters.destroy', $p) }}" onsubmit="return confirm('Delete this poster?')">
                            @csrf @method('DELETE')<button class="link danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">No posters yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    @else
        <div class="grid posters">
            @forelse ($posters as $p)
                <div @class(['card', 'tile', 'is-hidden' => ! $p->is_active])>
                    @unless ($p->in_all)<span class="badge-all" title="Shown only in its category">Not in All</span>@endunless
                    <img src="{{ \App\Support\Media::url($p->image_path) }}" alt="" loading="lazy" data-title="{{ $p->title['en'] ?? '' }}">
                    <strong>{{ $p->title['en'] ?? '' }}</strong>
                    <small>{{ $p->category->name['en'] ?? '' }} · {{ $when($p) }}</small>
                    <div class="actions">
                        <form method="post" action="{{ route('admin.posters.in-all', $p) }}">
                            @csrf @method('PATCH')
                            <button class="link">{{ $p->in_all ? 'Remove from All' : 'Add to All' }}</button>
                        </form>
                        <a href="{{ route('admin.posters.edit', $p) }}">Edit</a>
                        <form method="post" action="{{ route('admin.posters.destroy', $p) }}" onsubmit="return confirm('Delete this poster?')">
                            @csrf @method('DELETE')<button class="link danger">Delete</button>
                        </form>
                    </div>
                </div>
            @empty
                <p>No posters yet.</p>
            @endforelse
        </div>
    @endif
    {{ $posters->links('admin.pagination') }}

    {{-- Click a picture: big view; ← → or the arrows for the next one, Esc or click to close. --}}
    <div id="zoom">
        <button class="nav prev" type="button" aria-label="Previous">‹</button>
        <img alt="">
        <button class="nav next" type="button" aria-label="Next">›</button>
        <div class="cap"></div>
    </div>
    <script>
        (function () {
            const imgs = [...document.querySelectorAll('.grid.posters .tile img, .poster-list img.zoom')];
            const box = document.getElementById('zoom'), big = box.querySelector('img'), cap = box.querySelector('.cap');
            let at = 0;
            const show = i => { at = (i + imgs.length) % imgs.length; big.src = imgs[at].src; cap.textContent = imgs[at].dataset.title || ''; box.classList.add('open'); };
            imgs.forEach((im, i) => im.addEventListener('click', () => show(i)));
            box.addEventListener('click', e => { if (!e.target.classList.contains('nav')) box.classList.remove('open'); });
            box.querySelector('.prev').addEventListener('click', () => show(at - 1));
            box.querySelector('.next').addEventListener('click', () => show(at + 1));
            document.addEventListener('keydown', e => {
                if (!box.classList.contains('open')) return;
                if (e.key === 'Escape') box.classList.remove('open');
                if (e.key === 'ArrowLeft') show(at - 1);
                if (e.key === 'ArrowRight') show(at + 1);
            });
        })();
    </script>
@endsection
