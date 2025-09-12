<h2>Perbandingan Ukuran Data</h2>
<table border="1" cellpadding="10">
    <tr>
        <th>Field</th>
        <th>Plaintext (bytes)</th>
        <th>Ciphertext (bytes)</th>
    </tr>
    @foreach($ukuran as $field => $value)
    <tr>
        <td>{{ $field }}</td>
        <td>{{ $value['plaintext'] }}</td>
        <td>{{ $value['ciphertext'] }}</td>
    </tr>
    @endforeach
</table>
