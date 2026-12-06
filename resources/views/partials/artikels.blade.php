<div class="d-grid gap-3">
    @if ($artikels->isEmpty())
        <div class="d-flex justify-content-center h1">
            There is no Article yet!!!
        </div>
    @else
        @foreach ($artikels as $artikel)
            <div class="card article-card reveal" style="transition-delay: {{ $loop->index * 0.08 }}s">
                <div class="card-body d-flex gap-3">
                    <div class="col article-card-img-wrap">
                        <img src="{{ asset('img/NewsImage/' . $artikel->artikelImagePath) }}"
                            alt="{{ $artikel->judulArtikel }}" width="450px">
                    </div>
                    <div class="col">
                        <div class="col">
                            <div class="card-title h5" style="font-weight: 700">
                                {{ $artikel->judulArtikel }}
                            </div>
                            <div class=""
                                style="font-size: 10px; font-weight: 600; color:#696969">
                                {{ $artikel->namaPenulisArtikel }} |
                                {{ \Carbon\Carbon::parse($artikel->tanggalArtikel)->format('d-m-Y') }}
                            </div>
                            <div class="card-text" style="font-weight: 500">
                                {{ Str::limit($artikel->isiArtikel, 250) }}</div>
                        </div>
                        <div class="col">
                            <a id="findMore" class="btn mt-3"
                                href="/articles/{{ $artikel['id'] }}"> Find More
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @endif
</div>
@if ($artikels->isNotEmpty())
    <div class="mt-2">
        {{ $artikels->links('pagination::bootstrap-5') }}
    </div>
@endif
