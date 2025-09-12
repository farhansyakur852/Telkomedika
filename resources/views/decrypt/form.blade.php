<!-- resources/views/decrypt/form.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Form Dekripsi AES-256-CBC</title>
</head>
<body>
    <h2>Form Dekripsi</h2>

    <form method="POST" action="{{ route('decrypt.process') }}">
        @csrf
        <label for="ciphertext">Ciphertext (base64):</label><br>
        <textarea name="ciphertext" id="ciphertext" rows="4" cols="50">{{ old('ciphertext') }}</textarea><br><br>

        <label for="iv">IV (base64):</label><br>
        <input type="text" name="iv" id="iv" value="{{ old('iv') }}" size="60"><br><br>

        <button type="submit">Dekripsi</button>
    </form>
</body>
</html>
