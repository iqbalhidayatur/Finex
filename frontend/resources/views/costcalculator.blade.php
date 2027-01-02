<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Cost Calculator</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    @vite('resources/css/global.css')
    @vite('resources/css/costcalculator.css')
    @vite('resources/js/costcalculator.js')
    @vite('resources/css/ai-assistant.css')
</head>

<body>
    <main>
        <section class="d-flex flex-row">
            <aside class="justify-content-start align-items-center flex-column ps-4 pe-4">
                @include('_sidebar')
            </aside>

            <div class="main-content">
                @include('_header')

            <div class="main cost-main">

                <div class="cost-heading">
                    <div>
                        <h1>Cost Calculator</h1>
                        <p>Calculate and manage your business costs with ease.</p>
                    </div>
                </div>

                <!-- Calculator Selector -->
                <div class="calculator-selector">
                    <button class="calculator-option active" data-calculator="production">
                        <i class="bi bi-box-seam"></i>
                        <span>Production</span>
                    </button>

                    <button class="calculator-option" data-calculator="resell">
                        <i class="bi bi-cart-check"></i>
                        <span>Resell</span>
                    </button>

                    <button class="calculator-option" data-calculator="custom">
                        <i class="bi bi-tools"></i>
                        <span>Custom</span>
                    </button>

                    <button class="calculator-option" data-calculator="other">
                        <i class="bi bi-receipt"></i>
                        <span>Other</span>
                    </button>
                </div>

                <!-- PRODUCTION CALCULATOR -->
                <div class="calculator-panel" id="production">

                    <div class="calculator-heading">
                        <div class="calculator-heading-icon">
                            <i class="bi bi-box-seam"></i>
                        </div>
                        <div>
                            <h2>Production Calculator</h2>
                            <p>Calculate the cost of manufacturing your products.</p>
                        </div>
                    </div>

                    <div class="calculator-card">
                        <h3>Product Information</h3>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label>Select Saved Product</label>

                                <div class="d-flex align-items-center gap-2">
                                    <select class="form-select" id="production-product">
                                        <option value="">Create New Product</option>
                                    </select>

                                    <button
                                        type="button"
                                        class="btn-delete"
                                        id="delete-production-product"
                                        title="Delete Product"
                                        disabled
                                    >
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label>Product Name</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="production-product-name"
                                    placeholder="Enter product name"
                                >
                            </div>

                            <div class="col-md-6">
                                <label>Production Quantity</label>

                                <div class="input-group">
                                    <input
                                        type="number"
                                        class="form-control"
                                        id="production-quantity"
                                        placeholder="0"
                                    >
                                    <span class="input-group-text">Units</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="calculator-card">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h3>Raw Materials</h3>
                                <p>Add materials used in production.</p>
                            </div>
                            <button type="button" class="btn-add" data-add-row="production">
                                <i class="bi bi-plus-lg"></i> Add Material
                            </button>
                        </div>

                        <div class="table-responsive">
                            <table class="table cost-table">
                                <thead>
                                    <tr>
                                        <th>Material Name</th>
                                        <th>Quantity</th>
                                        <th>Unit</th>
                                        <th>Price / Unit</th>
                                        <th>Total</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody id="production-materials">
                                    <tr>
                                        <td>
                                            <input type="text" class="form-control material-name" placeholder="e.g. Flour">
                                        </td>
                                        <td>
                                            <input type="number" class="form-control material-quantity" placeholder="0" min="0" step="any">
                                        </td>
                                        <td>
                                            <select class="form-select material-unit">
                                                <option>Kg</option>
                                                <option>Gram</option>
                                                <option>Liter</option>
                                                <option>ML</option>
                                                <option>Pcs</option>
                                                <option>Pack</option>
                                            </select>
                                        </td>
                                        <td>
                                            <input
                                                type="text"
                                                inputmode="numeric"
                                                class="form-control material-price"
                                                placeholder="0"
                                            >
                                        </td>
                                        <td class="cost-value">Rp 0</td>
                                        <td>
                                            <button
                                                type="button"
                                                class="btn-delete"
                                                id="delete-production-product"
                                                title="Delete Product"
                                                disabled
                                            >
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="calculator-card">
                        <h3>Additional Costs</h3>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label>Labor Cost</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control" placeholder="0">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label>Production Overhead</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control" placeholder="0">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="cost-summary">
                        <h3>Production Summary</h3>
                        <div class="summary-row">
                            <span>Raw Material Cost</span>
                            <strong>Rp 0</strong>
                        </div>
                        <div class="summary-row">
                            <span>Additional Cost</span>
                            <strong>Rp 0</strong>
                        </div>
                        <div class="summary-row total">
                            <span>Total Production Cost</span>
                            <strong>Rp 0</strong>
                        </div>
                        <div class="summary-row">
                            <span>Cost Per Unit (HPP)</span>
                            <strong class="highlight">Rp 0</strong>
                        </div>
                    </div>
                </div>

                <!-- RESELL CALCULATOR -->
                <div class="calculator-panel d-none" id="resell">

                    <div class="calculator-heading">
                        <div class="calculator-heading-icon resell-color">
                            <i class="bi bi-cart-check"></i>
                        </div>
                        <div>
                            <h2>Resell Calculator</h2>
                            <p>Calculate purchasing costs and determine your selling price.</p>
                        </div>
                    </div>

                    <div class="calculator-card">
                        <h3>Product Information</h3>

                        <div class="row g-3">
                            <!-- Tambahan Dropdown + Delete Product -->
                            <div class="col-md-6">
                                <label>Select Saved Product</label>
                                <div class="d-flex align-items-center gap-2">
                                    <select class="form-select" id="resell-product">
                                        <option value="">Create New Product</option>
                                    </select>

                                    <button
                                        type="button"
                                        class="btn-delete"
                                        id="delete-resell-product"
                                        title="Delete Product"
                                        disabled
                                    >
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label>Product Name</label>
                                <input type="text" class="form-control" id="resell-product-name" placeholder="Enter product name">
                            </div>

                            <div class="col-md-6">
                                <label>Purchase Quantity</label>
                                <input type="number" class="form-control" id="resell-quantity" placeholder="0">
                            </div>

                            <div class="col-md-6">
                                <label>Purchase Price / Unit</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="text" inputmode="numeric" class="form-control money-input" id="resell-price" placeholder="0">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label>Desired Profit Margin (%)</label>
                                <div class="input-group">
                                    <input type="number" class="form-control" id="resell-margin" placeholder="0">
                                    <span class="input-group-text">%</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="calculator-card">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h3>Additional Costs</h3>
                                <p>Include shipping, packaging, and other expenses.</p>
                            </div>
                            <button type="button" class="btn-add" data-add-row="resell">
                                <i class="bi bi-plus-lg"></i> Add Cost
                            </button>
                        </div>

                        <div class="table-responsive">
                            <table class="table cost-table">
                                <thead>
                                    <tr>
                                        <th>Cost Description</th>
                                        <th>Amount</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody id="resell-costs">
                                    <tr>
                                        <td><input class="form-control" placeholder="e.g. Shipping"></td>
                                        <td><input type="number" class="form-control" placeholder="0"></td>
                                        <td>
                                            <button type="button" class="btn-delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="cost-summary">
                        <h3>Resell Summary</h3>
                        <div class="summary-row">
                            <span>Total Purchase Cost</span>
                            <strong>Rp 0</strong>
                        </div>
                        <div class="summary-row">
                            <span>Additional Costs</span>
                            <strong>Rp 0</strong>
                        </div>
                        <div class="summary-row total">
                            <span>Total Capital</span>
                            <strong>Rp 0</strong>
                        </div>
                        <div class="summary-row">
                            <span>Cost Per Unit</span>
                            <strong>Rp 0</strong>
                        </div>
                        <div class="summary-row">
                            <span>Recommended Selling Price</span>
                            <strong class="highlight">Rp 0</strong>
                        </div>
                        <div class="summary-row">
                            <span>Estimated Profit</span>
                            <strong class="highlight">Rp 0</strong>
                        </div>
                    </div>
                </div>

                <!-- CUSTOM CALCULATOR -->
                <div class="calculator-panel d-none" id="custom">

                    <div class="calculator-heading">
                        <div class="calculator-heading-icon custom-color">
                            <i class="bi bi-tools"></i>
                        </div>
                        <div>
                            <h2>Custom Calculator</h2>
                            <p>Create your own cost calculation with flexible components.</p>
                        </div>
                    </div>

                    <div class="calculator-card">
                        <h3>Calculation Information</h3>

                        <div class="row g-3">
                            <!-- Tambahan Dropdown + Delete Custom Calculation -->
                            <div class="col-md-6">
                                <label>Select Saved Calculation</label>
                                <div class="d-flex align-items-center gap-2">
                                    <select class="form-select" id="custom-product">
                                        <option value="">Create New Calculation</option>
                                    </select>

                                    <button
                                        type="button"
                                        class="btn-delete"
                                        id="delete-custom-product"
                                        title="Delete Calculation"
                                        disabled
                                    >
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label>Calculation Name</label>
                                <input type="text" class="form-control" id="custom-name" placeholder="Enter calculation name">
                            </div>

                            <div class="col-md-6">
                                <label>Quantity</label>
                                <input type="number" class="form-control" id="custom-quantity" placeholder="0" min="0" step="any">
                            </div>

                            <div class="col-12">
                                <label>Description</label>
                                <textarea class="form-control" id="custom-description" rows="3" placeholder="Describe your calculation..."></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="calculator-card">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h3>Cost Components</h3>
                                <p>Add any cost components you need.</p>
                            </div>
                            <button type="button" class="btn-add" data-add-row="custom">
                                <i class="bi bi-plus-lg"></i> Add Component
                            </button>
                        </div>

                        <div class="table-responsive">
                            <table class="table cost-table">
                                <thead>
                                    <tr>
                                        <th>Component Name</th>
                                        <th>Quantity</th>
                                        <th>Price / Unit</th>
                                        <th>Total</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody id="custom-components">
                                    <tr>
                                        <td><input class="form-control" placeholder="Component name"></td>
                                        <td><input type="number" class="form-control" placeholder="0" min="0" step="any"></td>
                                        <td><input type="text" inputmode="numeric" class="form-control money-input" placeholder="0"></td>
                                        <td class="cost-value">Rp 0</td>
                                        <td>
                                            <button type="button" class="btn-delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="cost-summary">
                        <h3>Custom Summary</h3>
                        <div class="summary-row total">
                            <span>Total Cost</span>
                            <strong>Rp 0</strong>
                        </div>
                        <div class="summary-row">
                            <span>Cost Per Unit</span>
                            <strong class="highlight">Rp 0</strong>
                        </div>
                    </div>
                </div>

                <!-- OTHER CALCULATOR -->
                <div class="calculator-panel d-none" id="other">

                    <div class="calculator-heading">
                        <div class="calculator-heading-icon other-color">
                            <i class="bi bi-receipt"></i>
                        </div>
                        <div>
                            <h2>Other Cost Calculator</h2>
                            <p>Track and calculate other business expenses.</p>
                        </div>
                    </div>

                    <div class="calculator-card">
                        <h3>Expense Information</h3>

                        <div class="row g-3">
                            <!-- Tambahan Dropdown + Delete Expense -->
                            <div class="col-md-6">
                                <label>Select Saved Expense</label>
                                <div class="d-flex align-items-center gap-2">
                                    <select class="form-select" id="other-expense">
                                        <option value="">Create New Expense</option>
                                    </select>

                                    <button
                                        type="button"
                                        class="btn-delete"
                                        id="delete-other-expense"
                                        title="Delete Expense"
                                        disabled
                                    >
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label>Expense Name</label>
                                <input type="text" class="form-control" id="other-name" placeholder="e.g. Monthly Electricity">
                            </div>

                            <div class="col-md-6">
                                <label>Expense Category</label>
                                <select class="form-select" id="other-category">
                                    <option value="">Select category</option>
                                    <option value="Utilities">Utilities</option>
                                    <option value="Rent">Rent</option>
                                    <option value="Marketing">Marketing</option>
                                    <option value="Transport">Transport</option>
                                    <option value="Operational">Operational</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label>Expense Amount</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="text" inputmode="numeric" class="form-control money-input" id="other-amount" placeholder="0">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label>Frequency</label>
                                <select class="form-select" id="other-frequency">
                                    <option value="One-time">One-time</option>
                                    <option value="Daily">Daily</option>
                                    <option value="Weekly">Weekly</option>
                                    <option value="Monthly">Monthly</option>
                                    <option value="Yearly">Yearly</option>
                                </select>
                            </div>

                            <div class="col-12">
                                <label>Description</label>
                                <textarea class="form-control" id="other-description" rows="3" placeholder="Additional expense details..."></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="cost-summary">
                        <h3>Expense Summary</h3>
                        <div class="summary-row">
                            <span>Expense Amount</span>
                            <strong>Rp 0</strong>
                        </div>
                        <div class="summary-row total">
                            <span>Total Expense</span>
                            <strong class="highlight">Rp 0</strong>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="calculator-actions">

                    <button type="button" class="btn-reset">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </button>

                    <div class="calculator-action-right">
                        <button
                            type="button"
                            class="btn-save-product"
                            id="save-production-product"
                        >
                            <i class="bi bi-save"></i>
                            <span id="save-production-label">Save Product</span>
                        </button>
                    </div>
                </div>
            </div>  
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
