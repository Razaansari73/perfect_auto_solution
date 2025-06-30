<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title : 'Edit Vehicle' ?> - Perfect Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center py-12">
    <div class="max-w-md w-full space-y-8">
        <div class="text-center">
            <div class="mx-auto h-12 w-12 bg-blue-600 rounded-full flex items-center justify-center">
                <i class="fas fa-car text-white text-xl"></i>
            </div>
            <h2 class="mt-6 text-3xl font-extrabold text-gray-900">
                Edit Vehicle
            </h2>
        </div>
        <?php if ($this->session->flashdata('error')): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline"><?= $this->session->flashdata('error') ?></span>
                <button class="absolute top-0 bottom-0 right-0 px-4 py-3" onclick="this.parentElement.remove()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        <?php endif; ?>
        <?php if (validation_errors()): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                <?= validation_errors() ?>
                <button class="absolute top-0 bottom-0 right-0 px-4 py-3" onclick="this.parentElement.remove()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        <?php endif; ?>
        <form class="mt-8 space-y-6" method="POST">
            <div class="space-y-4">
                <div>
                    <label for="vehicle_type" class="block text-sm font-medium text-gray-700">Vehicle Type</label>
                    <select id="vehicle_type" name="vehicle_type" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                        <option value="">Select type</option>
                        <option value="Car" <?= set_select('vehicle_type', 'Car', isset($vehicle['vehicle_type']) && $vehicle['vehicle_type'] == 'Car') ?>>Car</option>
                        <option value="Bike" <?= set_select('vehicle_type', 'Bike', isset($vehicle['vehicle_type']) && $vehicle['vehicle_type'] == 'Bike') ?>>Bike</option>
                        <option value="Auto" <?= set_select('vehicle_type', 'Auto', isset($vehicle['vehicle_type']) && $vehicle['vehicle_type'] == 'Auto') ?>>Auto</option>
                    </select>
                </div>
                <div>
                    <label for="customer_name" class="block text-sm font-medium text-gray-700">Customer Name</label>
                    <input id="customer_name" name="customer_name" type="text" required value="<?= set_value('customer_name', isset($vehicle['customer_name']) ? $vehicle['customer_name'] : '') ?>"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                        placeholder="Enter customer name">
                </div>
                <div>
                    <label for="mobile_number" class="block text-sm font-medium text-gray-700">Mobile Number</label>
                    <input id="mobile_number" name="mobile_number" type="text" required value="<?= set_value('mobile_number', isset($vehicle['mobile_number']) ? $vehicle['mobile_number'] : '') ?>"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                        placeholder="Enter mobile number">
                </div>
                <div>
                    <label for="amount" class="block text-sm font-medium text-gray-700">Amount</label>
                    <input id="amount" name="amount" type="number" step="0.01" required value="<?= set_value('amount', isset($vehicle['amount']) ? $vehicle['amount'] : '') ?>"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                        placeholder="Enter amount">
                </div>
                <div>
                    <label for="payment_status" class="block text-sm font-medium text-gray-700">Payment Status</label>
                    <select id="payment_status" name="payment_status" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                        <option value="">Select status</option>
                        <option value="Paid" <?= set_select('payment_status', 'Paid', isset($vehicle['payment_status']) && $vehicle['payment_status'] == 'Paid') ?>>Paid</option>
                        <option value="Unpaid" <?= set_select('payment_status', 'Unpaid', isset($vehicle['payment_status']) && $vehicle['payment_status'] == 'Unpaid') ?>>Unpaid</option>
                    </select>
                </div>
                <div>
                    <label for="entry_date" class="block text-sm font-medium text-gray-700">Entry Date</label>
                    <input id="entry_date" name="entry_date" type="date" required value="<?= set_value('entry_date', isset($vehicle['entry_date']) ? $vehicle['entry_date'] : '') ?>"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                </div>
            </div>
            <div>
                <button type="submit"
                    class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                        <i class="fas fa-save"></i>
                    </span>
                    Save Changes
                </button>
            </div>
            <div class="text-center">
                <a href="<?= base_url('vehicles') ?>" class="text-blue-600 hover:text-blue-500 text-sm">Back to list</a>
            </div>
        </form>
    </div>
</body>
</html> 