<!DOCTYPE html>
<html lang="en">
<head>
    <title>Money Transfer</title>
    <style>
        body { font-family: sans-serif; max-width: 600px; margin: 40px auto; }
        .row { padding: 8px; border-bottom: 1px solid #ddd; }
        .success { color: green; }
        .error { color: red; }
        label { display: block; margin: 10px 0 2px; }
    </style>
</head>
<body>
    <h1>Money Transfer</h1>
    
    @if (session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        <p class="error">{{ $errors->first() }}</p>
    @endif

    <h2>Accounts</h2>
    @foreach ($accounts as $account)
        <div class="row">{{ $account->name }} - PHP{{ number_format($account->balance / 100, 2) }}</div>
    @endforeach

    <h2>Send Money</h2>
    <form method="POST" action="/transfer">
        @csrf

        <label>From</label>
        <select name="from_account_id">
            @foreach ($accounts as $account)
                <option value="{{ $account->id }}">{{ $account->name }}</option>
            @endforeach
        </select>

        <label>To</label>
        <select name="to_account_id">
            @foreach ($accounts as $account)
                <option value="{{ $account->id }}">{{ $account->name }}</option>
            @endforeach
        </select>

        <label>Amount (PHP)</label>
        <input type="number" name="amount" step="0.01" min="0.01" value="0.00">
        <button type="submit" style="margin-top: 12px;">Trasnfer</button>

        <label>History</label>
        @foreach ($transactions as $txn)
            <div class="row">
                #{{ $txn->id }} — ₱{{ number_format($txn->amount / 100, 2) }}
                (from {{ $txn->from_account_id }} to {{ $txn->to_account_id }})
                — {{ $txn->created_at->diffForHumans() }}
            </div>
        @endforeach
    </form>
</body>
</html>