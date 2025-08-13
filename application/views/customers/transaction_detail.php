<?php /** @var array $transaction */ /** @var array $customer */ ?>
<div class="bg-white rounded-lg shadow-md p-6">
  <div class="flex items-center justify-between mb-4">
    <h2 class="text-xl font-semibold text-gray-800">Transaction Detail</h2>
    <a href="<?= base_url('customers/transactions/' . (int)$transaction['customer_id']) ?>" class="px-3 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-md">
      Back to Transactions
    </a>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="bg-gray-50 p-4 rounded">
      <h3 class="font-medium text-gray-700 mb-2">Customer</h3>
      <p class="text-gray-800"><?= htmlspecialchars($customer['customer_name'] ?? 'N/A') ?></p>
      <p class="text-gray-600 text-sm"><?= htmlspecialchars($customer['mobile_number'] ?? 'N/A') ?></p>
    </div>
    <div class="bg-gray-50 p-4 rounded">
      <h3 class="font-medium text-gray-700 mb-2">Amount</h3>
      <p class="text-gray-800">₹<?= number_format($transaction['amount'], 2) ?></p>
      <p class="text-gray-600 text-sm">Type: <?= ucfirst($transaction['type']) ?></p>
    </div>
    <div class="bg-gray-50 p-4 rounded">
      <h3 class="font-medium text-gray-700 mb-2">Description</h3>
      <p class="text-gray-800 break-words"><?= htmlspecialchars($transaction['description'] ?? '') ?></p>
    </div>
    <div class="bg-gray-50 p-4 rounded">
      <h3 class="font-medium text-gray-700 mb-2">More</h3>
      <p class="text-gray-800">Payment Method: <?= htmlspecialchars($transaction['payment_method'] ?? 'N/A') ?></p>
      <p class="text-gray-800">Date: <?= date('d/m/Y H:i', strtotime($transaction['created_at'])) ?></p>
    </div>
  </div>
</div>
