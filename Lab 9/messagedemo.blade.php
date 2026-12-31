<!DOCTYPE html>
<html>
<head>
    <title>Message Bag, String Helper and trans_choice</title>
</head>
<body>
    <h2>1. Message Bag</h2>
    <ul>
        @foreach ($bag->all() as $message)
            <li>{{ $message }}</li>
        @endforeach
    </ul>
    <p>Total messages: {{ $bag->count() }}</p>
    <p>First email message: {{ $bag->first('email') }}</p>

    <h3>Validation Errors ($errors Message Bag)</h3>
    @if (session('success'))
        <p style="color: green">{{ session('success') }}</p>
    @endif

    <form method="POST" action="/message-demo" novalidate>
        @csrf
        <p>
            Name: <input type="text" name="name" value="{{ old('name') }}">
            @error('name') <span style="color: red">{{ $message }}</span> @enderror
        </p>
        <p>
            Email: <input type="text" name="email" value="{{ old('email') }}">
            @error('email') <span style="color: red">{{ $message }}</span> @enderror
        </p>
        <button type="submit">Submit</button>
    </form>

    <h2>2. String Helper Functions</h2>
    <table border="1" cellpadding="6">
        @foreach ($strings as $function => $result)
            <tr><td>{{ $function }}</td><td>{{ $result }}</td></tr>
        @endforeach
    </table>

    <h2>3. trans_choice()</h2>
    @foreach ([0, 1, 5] as $count)
        <p>{{ trans_choice('messages.apples', $count) }}</p>
    @endforeach
</body>
</html>
