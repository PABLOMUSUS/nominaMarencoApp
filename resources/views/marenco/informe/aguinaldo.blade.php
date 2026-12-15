
<div class="content-body">

    <section class="card">

        <div id="aguinaldo-invoice-template"
             class="card-body printableArea">

            {{-- Información de la empresa --}}

            <div class="text-center">

                <b class="text-danger">
                    {{ strtoupper($companyName) }}
                </b>

                <br>

                <b class="text-success">
                    {{ $companyId }}
                </b>

            </div>

            <br>

            {{-- Información del empleado --}}

            <div class="row pt-2">

                <div class="col-sm-12 text-center">

                    <h3>
                        COMPROBANTE DE PAGO DE AGUINALDO
                    </h3>

                </div>

                <div class="col-md-6 col-sm-12">

                    <ul class="px-0 list-unstyled">

                        <li>
                            <b>CÓDIGO DE EMPLEADO:</b>
                            {{ $empId }}
                        </li>

                        <li>
                            <b>NOMBRE COMPLETO:</b>
                            {{ $firstName }} {{ $lastName }}
                        </li>

                    </ul>

                </div>

            </div>

            <hr>

            {{-- Detalle de ingresos --}}

            <div class="pt-2">

                <div class="table-responsive">

                    <table class="table">

                        <thead>

                            <tr>

                                <th>#</th>

                                <th>FECHA</th>

                                <th class="text-right">
                                    SALARIO BRUTO
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            @foreach($earnings as $earning)

                                @php

                                    $exchangeRate = (float) $earning->Exchange_Rate;

                                    $netPay = (float) $earning->GrossSalary / $exchangeRate;

                                    $earningDate = \Carbon\Carbon::parse(
                                        $earning->Dates
                                    )->locale('es')->translatedFormat('F');

                                @endphp

                                <tr>

                                    <th>
                                        {{ $loop->iteration }}
                                    </th>

                                    <td>
                                        {{ ucfirst($earningDate) }}
                                    </td>

                                    <td class="text-right">

                                        {{ number_format($netPay, 2) }}

                                    </td>

                                </tr>

                            @endforeach

                            {{-- Total --}}

                            <tr>

                                <td></td>

                                <td>
                                    <h5>
                                        <b>TOTAL ACUMULADO</b>
                                    </h5>
                                </td>

                                <td class="text-right">

                                    <h5>
                                        <b>{{ number_format($totalSum, 2) }}</b>
                                    </h5>

                                </td>

                            </tr>

                            {{-- Aguinaldo --}}

                            <tr>

                                <td></td>

                                <td>
                                    <h5>
                                        <b>AGUINALDO A PAGAR</b>
                                    </h5>
                                </td>

                                <td class="text-right">

                                    <h5>
                                        <b>{{ number_format($bonusToPay, 2) }}</b>
                                    </h5>

                                </td>

                            </tr>

                        </tbody>

                    </table>

                </div>

            </div>

            {{-- Período y firma --}}

            <div class="row">

                <div class="col-md-12">

                    <br><br>

                    <table class="table table-borderless table-sm">

                        <tbody>

                            <tr>

                                <td>

                                    <b>PERÍODO:</b>

                                    {{ \Carbon\Carbon::parse($periodFrom)->format('d/m/Y') }}

                                    <b> HASTA: </b>

                                    {{ \Carbon\Carbon::parse($periodTo)->format('d/m/Y') }}

                                </td>

                            </tr>

                            <tr>

                                <td>

                                    <br>

                                    <b>RECIBIDO POR:</b>

                                    ______________________________

                                </td>

                            </tr>

                        </tbody>

                    </table>

                </div>

            </div>

            {{-- Campos ocultos para futura integración con correo --}}

            <input type="hidden"
                   id="aguinaldo_employee_id"
                   value="{{ $employeeIdInternal }}">

            <input type="hidden"
                   id="aguinaldo_payroll_from"
                   value="{{ $periodFrom }}">

            <input type="hidden"
                   id="aguinaldo_payroll_to"
                   value="{{ $endDatePayroll }}">

        </div>

        {{-- Botón de impresión --}}

        <div class="text-center no-print">

            <button type="button"
                    class="btn btn-danger btn-lg my-1"
                    onclick="printAguinaldoReport()">

                <i class="la la-print"></i>

                Imprimir

            </button>

        </div>

    </section>

</div>
