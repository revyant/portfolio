<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    @vite(['resources/css/app.css'])
</head>
<body>

<div class="container" style="padding: 2rem 0;">
    <h1 style="margin-bottom: 1.5rem;">Submissions</h1>

    <div style="display: grid; gap: 1rem;">
        @foreach($submissions as $item)
            <div class="card">
                <strong>{{ $item->name }}</strong> ({{ $item->email }})<br>
                <small>{{ $item->type }} | {{ $item->budget }}</small>

                <p style="margin-top: 0.75rem;">
                    {{ $item->message }}
                </p>

                @if($item->referral_name)
                    <small>Referral: {{ $item->referral_name }}</small>
                @endif

                <br>
                <small>{{ $item->created_at }}</small>

                <form
                    action="{{ route('admin.delete', $item->id) }}"
                    method="POST"
                    style="margin-top: 0.75rem;"
                >
                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="btn btn-small"
                        style="background: #222;"
                        onclick="return confirm('Delete this submission?')"
                    >
                        Delete
                    </button>
                </form>
            </div>
        @endforeach
    </div>
</div>

</body>
</html>
