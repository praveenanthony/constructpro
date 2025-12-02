<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - {{ $invoice->invoice_number }}</title>
    @vite('resources/css/app.css')
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="p-10 bg-white text-gray-800 font-sans">
    <!-- Header -->
    <div class="flex justify-between items-start border-b pb-4">
        <div>
            <h2 class="text-lg font-bold">Constructpro (PVT) Ltd.</h2>
            <p>No. 110, Park Street, Colombo 02, Sri Lanka</p>
            <p>Post Box - 85321</p>
            <p>Tel: +94 77 971 6200</p>
            <p>Fax: +94 11 222 3537</p>
            <p>Email: info@constructpro.com.sl</p>
            <p>Website: www.constructpro.com</p>
        </div>
        <div>
            <img src="{{ asset('images/logo.png') }}" alt="Company Logo" class="w-40 h-auto object-contain">
        </div>
    </div>

    <!-- Title -->
    <div class="text-right mt-6 mb-8">
        <h1 class="text-2xl font-bold text-gray-900 border-b-2 border-orange-500 inline-block pb-1">
            CONSTRUCTION INVOICE
        </h1>
    </div>

    <!-- Client & Invoice Details -->
    <div class="flex justify-between mb-6">
        <div>
            <h3 class="font-semibold text-lg mb-1">Bill To:</h3>
            <p>{{ $invoice->client->f_name . ' ' . $invoice->client->l_name }}</p>
            <p>{{ $invoice->client->address }}</p>
        </div>

        <div class="text-right">
            <table class="text-sm">
                <tr>
                    <td class="font-semibold pr-4">Invoice #:</td>
                    <td>{{ $invoice->invoice_number }}</td>
                </tr>
                <tr>
                    <td class="font-semibold pr-4">Invoice Date:</td>
                    <td>{{ $invoice->created_at->format('Y-m-d') }}</td>
                </tr>
                <tr>
                    <td class="font-semibold pr-4">Project:</td>
                    <td>{{ $invoice->project->project_name ?? 'N/A' }}</td>
                </tr>
            </table>
        </div>
    </div>

    <!-- Invoice Table -->
    <div class="mt-4">
        <table class="w-full border-collapse text-sm">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="border border-gray-300 px-3 py-2 text-left w-12">#</th>
                    <th class="border border-gray-300 px-3 py-2 text-left">Description</th>
                    <th class="border border-gray-300 px-3 py-2 text-right w-40">Amount (LKR)</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($invoice->items as $index => $item)
                <tr class="hover:bg-gray-50">
                    <td class="border border-gray-300 px-3 py-2 text-center">{{ $index + 1 }}</td>
                    <td class="border border-gray-300 px-3 py-2">{{ $item->activity->activity ?? 'N/A' }}</td>
                    <td class="border border-gray-300 px-3 py-2 text-right">{{ number_format($item->amount, 2) }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="text-center text-gray-500 py-3 border border-gray-300">
                        No activities found.
                    </td>
                </tr>
                @endforelse

                <!-- Totals -->
                <tr class="font-semibold bg-gray-50">
                    <td colspan="2" class="text-right px-3 py-2">Subtotal</td>
                    <td class="border border-gray-300 px-3 py-2 text-right">{{ number_format($invoice->subtotal, 2) }}
                    </td>
                </tr>
                <tr class="font-semibold bg-gray-50">
                    <td colspan="2" class="text-right px-3 py-2">Discount</td>
                    <td class="border border-gray-300 px-3 py-2 text-right">{{ number_format($invoice->discount, 2) }}
                    </td>
                </tr>
                <tr class="font-bold bg-orange-50">
                    <td colspan="2" class="text-right px-3 py-2 text-orange-700">Total</td>
                    <td class="border border-gray-300 px-3 py-2 text-right text-orange-700">
                        {{ number_format($invoice->total, 2) }}
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Footer -->
    <div class="mt-10 flex justify-between text-sm text-gray-600">
        <div>
            <p>Thank you for your business!</p>
            <p>Please make all checks payable to <strong>Constructpro (PVT) Ltd.</strong></p>
        </div>
        <div class="text-right">
            <p>Authorized Signature: ______________________</p>
            <p class="mt-1 text-xs">Date: ______________________</p>
        </div>
    </div>

    <!-- Auto Print and Redirect Back -->
    <script>
        window.onload = function() {
            window.print();

            // After printing (or canceling), go back to previous page
            window.onafterprint = function() {
                window.history.back();
            };
        };
    </script>

</body>

</html>
