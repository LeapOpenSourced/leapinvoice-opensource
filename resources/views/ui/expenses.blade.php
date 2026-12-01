<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SimpleBooks - Expenses</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-80 bg-slate-900 text-white p-6">
            <div class="flex items-center gap-3 mb-8">
                <div class="w-12 h-12 bg-teal-500 rounded-xl flex items-center justify-center">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <h1 class="text-xl font-semibold">SimpleBooks</h1>
            </div>

            <nav class="space-y-2">
                <a href="/ui/dashboard" class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-300 hover:bg-slate-800 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                    </svg>
                    Dashboard
                </a>
                
                <a href="/ui/expenses" class="flex items-center gap-3 px-4 py-3 rounded-lg bg-slate-800 text-teal-400 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                    </svg>
                    Expenses
                </a>
                
                <a href="/ui/invoices" class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-300 hover:bg-slate-800 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    Invoices
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-8">
            <div class="max-w-7xl mx-auto">
                <!-- Header -->
                <div class="flex justify-between items-start mb-8">
                    <div>
                        <h1 class="text-3xl font-bold text-slate-900 mb-2">Expenses</h1>
                        <p class="text-slate-500">Track your business expenses</p>
                    </div>
                    <button class="bg-teal-500 hover:bg-teal-600 text-white px-6 py-3 rounded-lg flex items-center gap-2 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Add Expense
                    </button>
                </div>

                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <p class="text-slate-500 text-sm mb-2">Total Expenses</p>
                        <p class="text-4xl font-bold text-slate-900">£554.50</p>
                    </div>
                    
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <p class="text-slate-500 text-sm mb-2">VAT Reclaimable</p>
                        <p class="text-4xl font-bold text-emerald-500">£110.90</p>
                    </div>
                    
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <p class="text-slate-500 text-sm mb-2">Number of Expenses</p>
                        <p class="text-4xl font-bold text-slate-900">4</p>
                    </div>
                </div>

                <!-- Expenses Table -->
                <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-4 text-left text-sm font-medium text-slate-500">Description</th>
                                <th class="px-6 py-4 text-left text-sm font-medium text-slate-500">Vendor</th>
                                <th class="px-6 py-4 text-left text-sm font-medium text-slate-500">Category</th>
                                <th class="px-6 py-4 text-left text-sm font-medium text-slate-500">Date</th>
                                <th class="px-6 py-4 text-right text-sm font-medium text-slate-500">Amount</th>
                                <th class="px-6 py-4 text-right text-sm font-medium text-slate-500">VAT</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 text-slate-900">Office Supplies</td>
                                <td class="px-6 py-4 text-slate-600">Staples</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-teal-100 text-teal-700">
                                        Office
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-slate-600">15 Jan 2024</td>
                                <td class="px-6 py-4 text-right text-slate-900 font-medium">£250.00</td>
                                <td class="px-6 py-4 text-right text-slate-600">£50.00</td>
                            </tr>
                            
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 text-slate-900">Software Subscription</td>
                                <td class="px-6 py-4 text-slate-600">Adobe</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-700">
                                        Software
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-slate-600">12 Jan 2024</td>
                                <td class="px-6 py-4 text-right text-slate-900 font-medium">£99.00</td>
                                <td class="px-6 py-4 text-right text-slate-600">£19.80</td>
                            </tr>
                            
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 text-slate-900">Client Lunch</td>
                                <td class="px-6 py-4 text-slate-600">Restaurant XYZ</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-700">
                                        Meals
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-slate-600">10 Jan 2024</td>
                                <td class="px-6 py-4 text-right text-slate-900 font-medium">£85.50</td>
                                <td class="px-6 py-4 text-right text-slate-600">£17.10</td>
                            </tr>
                            
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 text-slate-900">Travel - Train Tickets</td>
                                <td class="px-6 py-4 text-slate-600">Railway Co</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-700">
                                        Travel
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-slate-600">8 Jan 2024</td>
                                <td class="px-6 py-4 text-right text-slate-900 font-medium">£120.00</td>
                                <td class="px-6 py-4 text-right text-slate-600">£24.00</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>