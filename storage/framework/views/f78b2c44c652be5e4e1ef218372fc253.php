

<?php $__env->startSection('title', 'Tax Calculator - Mr. Ramanagowda | Professional Legal Services'); ?>

<?php $__env->startSection('meta_description', 'Calculate your income tax liability with our free tax calculator. Get instant estimates for old and new tax regimes.'); ?>

<?php $__env->startSection('content'); ?>
    
    <section class="legal-why-choose" style="padding: var(--spacing-3xl) 0;">
        <div class="legal-container">
            <div style="text-align: center;">
                <h1 class="legal-section-title-light" style="font-size: 3rem; margin-bottom: var(--spacing-md);">Tax
                    Calculator</h1>
                <div class="legal-title-underline-light" style="margin: 0 auto var(--spacing-lg);"></div>
                <p style="color: rgba(255, 255, 255, 0.9); font-size: 1.2rem; max-width: 700px; margin: 0 auto;">
                    Calculate your income tax liability instantly
                </p>
            </div>
        </div>
    </section>

    
    <section class="legal-services">
        <div class="legal-container">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--spacing-3xl);">
                
                <div>
                    <div class="legal-service-card" style="border-top: 4px solid var(--gold-primary);">
                        <h2 class="legal-service-title">Income Tax Calculator</h2>
                        <p class="legal-service-description" style="margin-bottom: var(--spacing-xl);">
                            Use our simple tax calculator to estimate your income tax liability. Enter your details below to
                            get started.
                        </p>

                        <form id="taxCalculatorForm">
                            <div style="margin-bottom: var(--spacing-lg);">
                                <label for="financialYear"
                                    style="display: block; color: var(--gold-primary); font-weight: 600; margin-bottom: var(--spacing-sm);">
                                    Financial Year *
                                </label>
                                <select id="financialYear" name="financial_year" required
                                    style="width: 100%; padding: var(--spacing-md); border: 2px solid #e0e0e0; border-radius: 4px; font-family: var(--font-sans); font-size: 1rem; transition: all var(--transition-base) ease;"
                                    onfocus="this.style.borderColor='var(--gold-primary)'"
                                    onblur="this.style.borderColor='#e0e0e0'">
                                    <option value="2024-25">2024-25</option>
                                    <option value="2023-24">2023-24</option>
                                    <option value="2022-23">2022-23</option>
                                </select>
                            </div>

                            <div style="margin-bottom: var(--spacing-lg);">
                                <label for="age"
                                    style="display: block; color: var(--gold-primary); font-weight: 600; margin-bottom: var(--spacing-sm);">
                                    Age Group *
                                </label>
                                <select id="age" name="age" required
                                    style="width: 100%; padding: var(--spacing-md); border: 2px solid #e0e0e0; border-radius: 4px; font-family: var(--font-sans); font-size: 1rem; transition: all var(--transition-base) ease;"
                                    onfocus="this.style.borderColor='var(--gold-primary)'"
                                    onblur="this.style.borderColor='#e0e0e0'">
                                    <option value="below60">Below 60 years</option>
                                    <option value="60to80">60 to 80 years (Senior Citizen)</option>
                                    <option value="above80">Above 80 years (Super Senior Citizen)</option>
                                </select>
                            </div>

                            <div style="margin-bottom: var(--spacing-lg);">
                                <label for="income"
                                    style="display: block; color: var(--gold-primary); font-weight: 600; margin-bottom: var(--spacing-sm);">
                                    Annual Income (₹) *
                                </label>
                                <input type="number" id="income" name="income" required min="0" step="1000"
                                    style="width: 100%; padding: var(--spacing-md); border: 2px solid #e0e0e0; border-radius: 4px; font-family: var(--font-sans); font-size: 1rem; transition: all var(--transition-base) ease;"
                                    placeholder="Enter your annual income"
                                    onfocus="this.style.borderColor='var(--gold-primary)'"
                                    onblur="this.style.borderColor='#e0e0e0'">
                            </div>

                            <div style="margin-bottom: var(--spacing-lg);">
                                <label for="deductions"
                                    style="display: block; color: var(--gold-primary); font-weight: 600; margin-bottom: var(--spacing-sm);">
                                    Total Deductions (₹)
                                </label>
                                <input type="number" id="deductions" name="deductions" min="0" step="1000" value="0"
                                    style="width: 100%; padding: var(--spacing-md); border: 2px solid #e0e0e0; border-radius: 4px; font-family: var(--font-sans); font-size: 1rem; transition: all var(--transition-base) ease;"
                                    placeholder="80C, 80D, etc." onfocus="this.style.borderColor='var(--gold-primary)'"
                                    onblur="this.style.borderColor='#e0e0e0'">
                                <small
                                    style="display: block; color: var(--text-muted); margin-top: 0.25rem; font-size: 0.875rem;">
                                    Include deductions under Section 80C, 80D, etc.
                                </small>
                            </div>

                            <div style="margin-bottom: var(--spacing-xl);">
                                <label
                                    style="display: block; color: var(--gold-primary); font-weight: 600; margin-bottom: var(--spacing-md);">
                                    Tax Regime *
                                </label>
                                <div style="display: flex; flex-direction: column; gap: var(--spacing-sm);">
                                    <label
                                        style="display: flex; align-items: center; padding: var(--spacing-md); border: 2px solid #e0e0e0; border-radius: 4px; cursor: pointer; transition: all var(--transition-base) ease;"
                                        onmouseover="this.style.borderColor='var(--gold-primary)'"
                                        onmouseout="if(!this.querySelector('input').checked) this.style.borderColor='#e0e0e0'">
                                        <input type="radio" name="tax_regime" value="old" checked
                                            style="margin-right: var(--spacing-sm);"
                                            onchange="this.parentElement.style.borderColor='var(--gold-primary)'; document.querySelectorAll('input[name=tax_regime]').forEach(r => {if(r !== this) r.parentElement.style.borderColor='#e0e0e0'})">
                                        <span style="color: var(--text-dark); font-weight: 500;">Old Tax Regime (with
                                            deductions)</span>
                                    </label>
                                    <label
                                        style="display: flex; align-items: center; padding: var(--spacing-md); border: 2px solid #e0e0e0; border-radius: 4px; cursor: pointer; transition: all var(--transition-base) ease;"
                                        onmouseover="this.style.borderColor='var(--gold-primary)'"
                                        onmouseout="if(!this.querySelector('input').checked) this.style.borderColor='#e0e0e0'">
                                        <input type="radio" name="tax_regime" value="new"
                                            style="margin-right: var(--spacing-sm);"
                                            onchange="this.parentElement.style.borderColor='var(--gold-primary)'; document.querySelectorAll('input[name=tax_regime]').forEach(r => {if(r !== this) r.parentElement.style.borderColor='#e0e0e0'})">
                                        <span style="color: var(--text-dark); font-weight: 500;">New Tax Regime (without
                                            deductions)</span>
                                    </label>
                                </div>
                            </div>

                            <button type="submit" class="legal-cta-button"
                                style="width: 100%; margin: 0; display: flex; align-items: center; justify-content: center; gap: var(--spacing-sm);">
                                <span>Calculate Tax</span>
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2">
                                    <path
                                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                                    <circle cx="12" cy="12" r="10" />
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>

                
                <div>
                    
                    <div id="taxResults" class="legal-service-card"
                        style="border-top: 4px solid var(--gold-primary); display: none; margin-bottom: var(--spacing-xl);">
                        <h3 class="legal-service-title">Tax Calculation Results</h3>

                        <div style="margin-top: var(--spacing-xl);">
                            <div
                                style="display: flex; justify-content: space-between; padding: var(--spacing-md) 0; border-bottom: 1px solid #e0e0e0;">
                                <span style="color: var(--text-muted);">Gross Income:</span>
                                <span id="grossIncome" style="color: var(--text-dark); font-weight: 600;">₹0</span>
                            </div>
                            <div
                                style="display: flex; justify-content: space-between; padding: var(--spacing-md) 0; border-bottom: 1px solid #e0e0e0;">
                                <span style="color: var(--text-muted);">Total Deductions:</span>
                                <span id="totalDeductions" style="color: var(--text-dark); font-weight: 600;">₹0</span>
                            </div>
                            <div
                                style="display: flex; justify-content: space-between; padding: var(--spacing-md) 0; border-bottom: 2px solid var(--gold-primary);">
                                <span style="color: var(--text-muted);">Taxable Income:</span>
                                <span id="taxableIncome" style="color: var(--text-dark); font-weight: 600;">₹0</span>
                            </div>
                            <div
                                style="display: flex; justify-content: space-between; padding: var(--spacing-md) 0; border-bottom: 1px solid #e0e0e0; margin-top: var(--spacing-md);">
                                <span style="color: var(--text-muted);">Income Tax:</span>
                                <span id="incomeTax" style="color: var(--gold-primary); font-weight: 600;">₹0</span>
                            </div>
                            <div
                                style="display: flex; justify-content: space-between; padding: var(--spacing-md) 0; border-bottom: 2px solid var(--gold-primary);">
                                <span style="color: var(--text-muted);">Health & Education Cess (4%):</span>
                                <span id="cess" style="color: var(--text-dark); font-weight: 600;">₹0</span>
                            </div>
                            <div
                                style="display: flex; justify-content: space-between; padding: var(--spacing-lg) 0; background-color: rgba(197, 154, 68, 0.1); margin: var(--spacing-md) calc(var(--spacing-md) * -1) 0; padding-left: var(--spacing-md); padding-right: var(--spacing-md); border-radius: 4px;">
                                <span style="color: var(--gold-primary); font-weight: 700; font-size: 1.1rem;">Total Tax
                                    Liability:</span>
                                <span id="totalTax"
                                    style="color: var(--gold-primary); font-weight: 700; font-size: 1.25rem;">₹0</span>
                            </div>
                        </div>

                        <div
                            style="margin-top: var(--spacing-lg); padding: var(--spacing-md); background-color: #f8f9fa; border-radius: 4px; border-left: 4px solid var(--gold-primary);">
                            <p
                                style="color: var(--text-muted); font-size: 0.875rem; margin: 0; display: flex; align-items: flex-start; gap: var(--spacing-sm);">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" style="flex-shrink: 0; margin-top: 0.125rem;">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="12" y1="16" x2="12" y2="12"></line>
                                    <line x1="12" y1="8" x2="12.01" y2="8"></line>
                                </svg>
                                <span>This is an approximate calculation. Please consult with a tax professional for
                                    accurate tax planning.</span>
                            </p>
                        </div>
                    </div>

                    
                    <div class="legal-service-card" style="border-top: 4px solid var(--gold-primary);">
                        <h3 class="legal-service-title">Tax Slabs (FY 2024-25)</h3>

                        <div style="margin-top: var(--spacing-lg);">
                            <h4 style="color: var(--gold-primary); font-size: 1.1rem; margin-bottom: var(--spacing-md);">Old
                                Tax Regime</h4>
                            <ul style="list-style: none; padding: 0; margin: 0 0 var(--spacing-xl) 0;">
                                <li
                                    style="padding: var(--spacing-sm) 0; border-bottom: 1px solid #e0e0e0; color: var(--text-dark);">
                                    <span style="color: var(--text-muted);">Up to ₹2,50,000:</span> <strong>Nil</strong>
                                </li>
                                <li
                                    style="padding: var(--spacing-sm) 0; border-bottom: 1px solid #e0e0e0; color: var(--text-dark);">
                                    <span style="color: var(--text-muted);">₹2,50,001 to ₹5,00,000:</span>
                                    <strong>5%</strong>
                                </li>
                                <li
                                    style="padding: var(--spacing-sm) 0; border-bottom: 1px solid #e0e0e0; color: var(--text-dark);">
                                    <span style="color: var(--text-muted);">₹5,00,001 to ₹10,00,000:</span>
                                    <strong>20%</strong>
                                </li>
                                <li style="padding: var(--spacing-sm) 0; color: var(--text-dark);">
                                    <span style="color: var(--text-muted);">Above ₹10,00,000:</span> <strong>30%</strong>
                                </li>
                            </ul>

                            <h4 style="color: var(--gold-primary); font-size: 1.1rem; margin-bottom: var(--spacing-md);">New
                                Tax Regime</h4>
                            <ul style="list-style: none; padding: 0; margin: 0;">
                                <li
                                    style="padding: var(--spacing-sm) 0; border-bottom: 1px solid #e0e0e0; color: var(--text-dark);">
                                    <span style="color: var(--text-muted);">Up to ₹3,00,000:</span> <strong>Nil</strong>
                                </li>
                                <li
                                    style="padding: var(--spacing-sm) 0; border-bottom: 1px solid #e0e0e0; color: var(--text-dark);">
                                    <span style="color: var(--text-muted);">₹3,00,001 to ₹6,00,000:</span>
                                    <strong>5%</strong>
                                </li>
                                <li
                                    style="padding: var(--spacing-sm) 0; border-bottom: 1px solid #e0e0e0; color: var(--text-dark);">
                                    <span style="color: var(--text-muted);">₹6,00,001 to ₹9,00,000:</span>
                                    <strong>10%</strong>
                                </li>
                                <li
                                    style="padding: var(--spacing-sm) 0; border-bottom: 1px solid #e0e0e0; color: var(--text-dark);">
                                    <span style="color: var(--text-muted);">₹9,00,001 to ₹12,00,000:</span>
                                    <strong>15%</strong>
                                </li>
                                <li
                                    style="padding: var(--spacing-sm) 0; border-bottom: 1px solid #e0e0e0; color: var(--text-dark);">
                                    <span style="color: var(--text-muted);">₹12,00,001 to ₹15,00,000:</span>
                                    <strong>20%</strong>
                                </li>
                                <li style="padding: var(--spacing-sm) 0; color: var(--text-dark);">
                                    <span style="color: var(--text-muted);">Above ₹15,00,000:</span> <strong>30%</strong>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <section class="legal-cta">
        <div class="legal-container">
            <h2 class="legal-cta-title">Need Professional Tax Planning?</h2>
            <p class="legal-cta-subtitle">
                Our tax experts can help you optimize your tax liability legally and efficiently. Contact us for
                personalized tax planning services.
            </p>
            <a href="<?php echo e(route('contact')); ?>" class="legal-cta-button">Schedule a Consultation</a>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script>
        document.getElementById('taxCalculatorForm').addEventListener('submit', function (e) {
            e.preventDefault();

            // Get form values
            const income = parseFloat(document.getElementById('income').value) || 0;
            const deductions = parseFloat(document.getElementById('deductions').value) || 0;
            const taxRegime = document.querySelector('input[name="tax_regime"]:checked').value;
            const age = document.getElementById('age').value;

            // Calculate taxable income
            let taxableIncome = income;
            if (taxRegime === 'old') {
                taxableIncome = Math.max(0, income - deductions);
            }

            // Calculate tax based on regime
            let tax = 0;

            if (taxRegime === 'old') {
                // Old tax regime slabs
                const exemptionLimit = age === 'below60' ? 250000 : (age === '60to80' ? 300000 : 500000);

                if (taxableIncome > exemptionLimit) {
                    if (taxableIncome <= 500000) {
                        tax = (taxableIncome - exemptionLimit) * 0.05;
                    } else if (taxableIncome <= 1000000) {
                        tax = (500000 - exemptionLimit) * 0.05 + (taxableIncome - 500000) * 0.20;
                    } else {
                        tax = (500000 - exemptionLimit) * 0.05 + 500000 * 0.20 + (taxableIncome - 1000000) * 0.30;
                    }
                }
            } else {
                // New tax regime slabs
                if (taxableIncome > 300000) {
                    if (taxableIncome <= 600000) {
                        tax = (taxableIncome - 300000) * 0.05;
                    } else if (taxableIncome <= 900000) {
                        tax = 300000 * 0.05 + (taxableIncome - 600000) * 0.10;
                    } else if (taxableIncome <= 1200000) {
                        tax = 300000 * 0.05 + 300000 * 0.10 + (taxableIncome - 900000) * 0.15;
                    } else if (taxableIncome <= 1500000) {
                        tax = 300000 * 0.05 + 300000 * 0.10 + 300000 * 0.15 + (taxableIncome - 1200000) * 0.20;
                    } else {
                        tax = 300000 * 0.05 + 300000 * 0.10 + 300000 * 0.15 + 300000 * 0.20 + (taxableIncome - 1500000) * 0.30;
                    }
                }
            }

            // Calculate cess (4%)
            const cess = tax * 0.04;
            const totalTax = tax + cess;

            // Format numbers
            const formatCurrency = (num) => '₹' + num.toLocaleString('en-IN', { maximumFractionDigits: 0 });

            // Display results
            document.getElementById('grossIncome').textContent = formatCurrency(income);
            document.getElementById('totalDeductions').textContent = formatCurrency(taxRegime === 'old' ? deductions : 0);
            document.getElementById('taxableIncome').textContent = formatCurrency(taxableIncome);
            document.getElementById('incomeTax').textContent = formatCurrency(tax);
            document.getElementById('cess').textContent = formatCurrency(cess);
            document.getElementById('totalTax').textContent = formatCurrency(totalTax);

            // Show results
            document.getElementById('taxResults').style.display = 'block';
            document.getElementById('taxResults').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        });
    </script>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('styles'); ?>
    <style>
        @media (max-width: 992px) {
            section>div>div[style*="grid-template-columns: 1fr 1fr"] {
                grid-template-columns: 1fr !important;
            }
        }
    </style>
<?php $__env->stopPush(); ?>


<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\admin\Desktop\lawyer\resources\views/frontend/tax-calculator.blade.php ENDPATH**/ ?>