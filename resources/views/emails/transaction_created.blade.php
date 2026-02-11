
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Receipt - {{ $transaction->transaction_number ?? 'Transaction' }}</title>
  <style>
    body { font-family: Arial, Helvetica, sans-serif; color: #333; background: #f6f8fa; padding: 20px; }
    .receipt { max-width: 680px; margin: 0 auto; background: #fff; border-radius: 6px; box-shadow: 0 2px 6px rgba(0,0,0,0.05); overflow: hidden; }
    .header { background: #0f74ff; color: #fff; padding: 20px; }
    .header h1 { margin: 0; font-size: 20px; }
    .header .meta { font-size: 13px; opacity: 0.95; margin-top: 6px; }
    .content { padding: 20px; }
    .row { display: flex; justify-content: space-between; margin-bottom: 12px; }
    .col { width: 48%; }
    .table { width: 100%; border-collapse: collapse; margin-top: 12px; }
    .table th, .table td { padding: 10px 8px; border-bottom: 1px solid #eee; text-align: left; }
    .table th { background: #fafafa; font-weight: 600; font-size: 13px; }
    .total-row td { border-top: 2px solid #e6e9ee; font-weight: 700; }
    .small { font-size: 13px; color: #666; }
    .btn { display: inline-block; padding: 10px 14px; background: #0f74ff; color: #fff; text-decoration: none; border-radius: 4px; margin-top: 14px; }
    .footer { background: #f7f9fb; padding: 14px 20px; font-size: 13px; color: #6b7280; text-align: center; }
    @media (max-width:600px){ .row { flex-direction: column } .col { width:100% } }
  </style>
</head>
<body>
  <div class="receipt">
    <div class="header">
      <h1>Payment Receipt</h1>
      <div class="meta">
        Receipt #: {{ $transaction->transaction_number ?? $transaction->id }} &nbsp;|&nbsp;
        Date: {{ \Carbon\Carbon::parse($transaction->transaction_date ?? $transaction->created_at)->toDayDateTimeString() }}
      </div>
    </div>

    <div class="content">
      <div class="row">
        <div class="col">
          <strong>Customer</strong>
          <div class="small">
            {{ $customer->name ?? 'Customer' }}<br>
            {{ $customer->email ?? '' }}<br>
            {{ optional($transaction->account)->account_number ? 'Account #: '.optional($transaction->account)->account_number : '' }}
          </div>
        </div>

        <div class="col" style="text-align:right;">
          <strong>Processed By</strong>
          <div class="small">
            {{ optional($transaction->processedBy)->name ?? ($transaction->processed_by ? 'User ID '.$transaction->processed_by : 'System') }}<br>
            Payment Method: {{ $transaction->payment_method ?? '—' }}<br>
            Reference #: {{ $transaction->reference_number ?? '—' }}
          </div>
        </div>
      </div>

      <table class="table" aria-labelledby="items">
        <thead>
          <tr>
            <th>Description</th>
            <th style="text-align:right;">Amount</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>
              {{ ucfirst($transaction->type) }} - {{ $transaction->notes ?? 'Transaction' }}
              <div class="small" style="margin-top:6px;">Transaction ID: {{ $transaction->id }}</div>
            </td>
            <td style="text-align:right;">{{ number_format($transaction->amount, 2) }}</td>
          </tr>
          <tr class="total-row">
            <td style="text-align:right;">Balance After</td>
            <td style="text-align:right;">{{ number_format($transaction->balance_after ?? 0, 2) }}</td>
          </tr>
        </tbody>
      </table>

      <p class="small" style="margin-top:14px;">
        This receipt confirms that we have processed the above transaction. If you have any questions, please reply to this email or contact support.
      </p>

      <a href="{{ config('app.url') }}" class="btn">View Account</a>
    </div>

    <div class="footer">
      {{ config('app.name') }} — {{ config('app.url') }}<br>
      Sent on {{ \Carbon\Carbon::now()->toDayDateTimeString() }}
    </div>
  </div>
</body>