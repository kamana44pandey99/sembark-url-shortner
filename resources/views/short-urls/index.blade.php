<x-app-layout>

    @if(auth()->user()->hasAnyRole(['Admin', 'Member']))
        
        <form method="POST" action="{{ route('short-urls.store') }}" align="center" class="mt-3">
            @csrf
            <label for="original_url">Create Short URL: </label>
            <input
                type="url"
                id="original_url"
                name="original_url"
                placeholder="Enter original URL"
                required
            >

            <button type="submit">
                Create
            </button>
        </form>

        @error('original_url')
            <p style="color:red;">{{ $message }}</p>
        @enderror
        <br>
        <hr>
        <br>
    @endif

    <div style="padding:2%;">
        <h3>Short URLs</h3>
        <table border="1" cellpadding="8" cellspacing="0" width="100%" style="text-align: center;">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Short URL</th>
                    <th>Original URL</th>
                    <th>Created By</th>
                    <th>Company</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($urls as $url)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            <a href="{{ url('/r/' . $url->short_code) }}" target="_blank">
                                {{ url('/r/' . $url->short_code) }}
                            </a>
                        </td>

                        <td>
                            <a href="{{ $url->original_url }}" target="_blank">
                                {{ \Illuminate\Support\Str::limit($url->original_url, 40) }}
                            </a>
                        </td>

                        <td>
                            {{ $url->creator->name ?? 'N/A' }}
                        </td>

                        <td>
                            {{ $url->company->name ?? 'N/A' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" align="center">
                            No short URLs found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
