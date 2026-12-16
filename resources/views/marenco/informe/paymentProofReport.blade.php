
<div>

    <div id="payment-proof-invoice-template">

        {{-- EMPRESA --}}
        <div class="row mb-4">

            <div class="col-md-6 col-sm-12 text-left text-md-left">
                
                <div style="display: flex; align-items: flex-start; gap: 15px;">

            <img
                src="{{ asset('app-assets/images/' . $company->Logo) }}"
                alt="Company Logo"
                style="width: 100px; height: 100px; object-fit: contain; flex-shrink: 0;"
                
            >

            <div style="flex: 1;">

                <ul class="ml-2 px-0 list-unstyled">

                    <li>
                        <strong>{{ $company->Company_Name }}</strong>
                    </li>

                    <li>
                        {{ $company->Company_ID }}
                    </li>

                    <li>
                        {{ $company->Company_Address }}
                    </li>

                    <li>
                        {{ $company->Company_Phone }}
                    </li>

                </ul>

            </div>

        </div>

                
            </div>

            <div class="col-md-6 col-sm-12 text-center text-md-right">

                <h3>
                    Employee ID:
                    <strong>{{ $empId }}</strong>
                </h3>

            </div>

        </div>


        <hr>


        {{-- INFORMACIÓN EMPLEADO --}}
        <div class="row">

            <div class="col-md-6">

                <ul class="list-unstyled">

                    <li>
                        <strong>Employee Name:</strong>
                        {{ $firstName }} {{ $lastName }}
                    </li>

                    <li>
                        <strong>Employee ID:</strong>
                        {{ $empId }}
                    </li>

                    <li>
                        <strong>Designation:</strong>
                        {{ $employee->Address }}
                    </li>

                </ul>

            </div>

        </div>


        <hr>


        {{-- INFORMACIÓN DE NÓMINA --}}
        <div class="row">

            <div class="col-md-4">

                <h5>
                    <strong>
                        Type of payroll: {{ $paymentTypeView }}
                    </strong>
                </h5>

            </div>

            <div class="col-md-4">

                <h5>
                    <strong>
                        {{ $currencyFormat }} Currency
                        ({{ $currencyName }} - {{ $currencySymbol }})
                    </strong>
                </h5>

            </div>

            <div class="col-md-4">

                <h5>
                    <strong>
                        Date:
                        {{ \Carbon\Carbon::parse($from)->format('d F, Y') }}
                        -
                        {{ \Carbon\Carbon::parse($end)->format('d F, Y') }}
                    </strong>
                </h5>

            </div>

        </div>


        <br>


        {{-- TABLA DE INGRESOS Y DEDUCCIONES --}}
        <div class="table-responsive">

            <table class="table table-striped table-bordered">

                <thead>

                    <tr>

                        <th>Earnings</th>

                        <th>Quantity</th>

                        <th class="text-right">Amount</th>

                        <th>Deductions</th>

                        <th class="text-right">Amount</th>

                    </tr>

                </thead>

                <tbody>

                    <tr>

                        <td>Basic Salary</td>

                        <td>-----</td>

                        <td class="text-right">
                            {{ $formatView }}{{ $currencySymbol }}
                            {{ number_format($basicSalary, 2) }}
                        </td>

                        <td>
                            Social Security {{ $socialSecurityRate }}%
                        </td>

                        <td class="text-right">
                            {{ $formatView }}
                            {{ number_format($totalSocialSecurity / $earning->Exchange_Rate, 2) }}
                        </td>

                    </tr>


                    <tr>

                        <td>Extra Hours 1.5</td>

                        <td>{{ $extra1 }}</td>

                        <td class="text-right">
                            {{ $formatView }}
                            {{ number_format($extra1Amount, 2) }}
                        </td>

                        <td>Salary Tax</td>

                        <td class="text-right">
                            {{ $formatView }}
                            {{ number_format($tax / $earning->Exchange_Rate, 2) }}
                        </td>

                    </tr>


                    <tr>

                        <td>Extra Hours 2.0</td>

                        <td>{{ $extra2 }}</td>

                        <td class="text-right">
                            {{ $formatView }}
                            {{ number_format($extra2Amount, 2) }}
                        </td>

                        <td>Loan</td>

                        <td class="text-right">
                            {{ $formatView }}
                            {{ number_format($loan / $earning->Exchange_Rate, 2) }}
                        </td>

                    </tr>


                    <tr>

                        <td>Bonus</td>

                        <td>-----</td>

                        <td class="text-right">
                            {{ $formatView }}
                            {{ number_format($bonus, 2) }}
                        </td>

                        <td>Assessment</td>

                        <td class="text-right">
                            {{ $formatView }}
                            {{ number_format($assessment / $earning->Exchange_Rate, 2) }}
                        </td>

                    </tr>


                    <tr>

                        <td>Commission</td>

                        <td>-----</td>

                        <td class="text-right">
                            {{ $formatView }}
                            {{ number_format($commission, 2) }}
                        </td>

                        <td>
                            Association {{ $associationRate }}%
                        </td>

                        <td class="text-right">
                            {{ $formatView }}
                            {{ number_format($totalAssociation / $earning->Exchange_Rate, 2) }}
                        </td>

                    </tr>


                    <tr>

                        <td>Ordinary Days</td>

                        <td>{{ $ordinary }}</td>

                        <td class="text-right">
                            {{ $formatView }}
                            {{ number_format($totalOrdinary, 2) }}
                        </td>

                        <td>Others</td>

                        <td class="text-right">
                            {{ $formatView }}
                            {{ number_format($otherDeduction / $earning->Exchange_Rate, 2) }}
                        </td>

                    </tr>


                    <tr>

                        <td>Allowance</td>

                        <td>-----</td>

                        <td class="text-right">
                            {{ $formatView }}
                            {{ number_format($allowance, 2) }}
                        </td>

                        <td>-----</td>

                        <td class="text-right">-----</td>

                    </tr>


                    <tr>

                        <td>Other Earning</td>

                        <td>-----</td>

                        <td class="text-right">
                            {{ $formatView }}
                            {{ number_format($otherEarning, 2) }}
                        </td>

                        <td>-----</td>

                        <td class="text-right">-----</td>

                    </tr>


                    <tr>

                        <td>Gross Salary</td>

                        <td>-----</td>

                        <td class="text-right">
                            {{ $formatView }}
                            {{ number_format($grossSalaryView, 2) }}
                        </td>

                        <td>Total Deduction</td>

                        <td class="text-right">
                            {{ $formatView }}
                            {{ number_format($totalDeductionView, 2) }}
                        </td>

                    </tr>


                    <tr>

                        <td colspan="4">
                            <h3>
                                <strong>NET Salary</strong>
                            </h3>
                        </td>

                        <td class="text-right">

                            <h3>
                                <strong>
                                    {{ $formatView }}
                                    {{ number_format($netPayView, 2) }}
                                </strong>
                            </h3>

                        </td>

                    </tr>

                </tbody>

                <tfoot>

                    <tr>

                        <th>Earnings</th>

                        <th>Quantity</th>

                        <th class="text-right">Amount</th>

                        <th>Deductions</th>

                        <th class="text-right">Amount</th>

                    </tr>

                </tfoot>

            </table>

        </div>


        {{-- CUENTA BANCARIA --}}
        <table class="table">

            <thead>

                <tr>

                    <th>
                        Account Number:
                        {{ $employee->AccountNumber }}
                    </th>

                </tr>

            </thead>

        </table>

    </div>


    {{-- BOTONES --}}
    <div class="row mt-3 no-print">

        <div class="col-md-12 text-center">

            <button type="button"
                    class="btn btn-danger btn-lg"
                    onclick="printPaymentProof()">

                <i class="bx bx-printer"></i>
                Imprimir

            </button>

        </div>

    </div>

</div>
