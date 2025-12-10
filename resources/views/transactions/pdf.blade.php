<h2>Transactions for {{ $user->name }}</h2>
<p>Generated: {{ $generated_at }}</p>
<table>
    <tr>
        <th>Date</th><th>Type</th><th>Category</th><th>Amount</th><th>Description</th>
    </tr>
    @foreach($transactions as $t)
    <tr>
        <td>{{ $t->date }}</td>
        <td>{{ $t->type }}</td>
        <td>{{ $t->category }}</td>
        <td>{{ $t->amount }}</td>
        <td>{{ $t->description }}</td>
    </tr>
    @endforeach
</table>