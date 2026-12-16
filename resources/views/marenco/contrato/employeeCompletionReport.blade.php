
<section class="card mt-3">

    <div id="invoice-template" class="card-body">

        <h3 class="text-center">
            <strong>Broking Labor-Management Contract</strong>
        </h3>

        <hr>

        {{-- INFORMACION DEL EMPLEADO --}}

        <div class="row">

            <div class="col-md-4">
                <h5>
                    Employee ID:
                    <strong>{{ $empId }}</strong>
                </h5>
            </div>

            <div class="col-md-4">
                <h5>
                    Employee Name:
                    <strong>{{ $firstName }} {{ $lastName }}</strong>
                </h5>
            </div>

            <div class="col-md-4">
                <h5>
                    Department:
                    <strong>{{ $department }}</strong>
                </h5>
            </div>

        </div>

        <br>

        <div class="row">

            <div class="col-md-4">
                <h5>
                    Contracted Date:
                    <strong>{{ $hireDate }}</strong>
                </h5>
            </div>

            <div class="col-md-4">
                <h5>
                    Ending Date:
                    <strong>{{ $endingDate }}</strong>
                </h5>
            </div>

        </div>

        <hr>

        {{-- TABLA DE INGRESOS --}}

        <div class="table-responsive">

            <table class="table table-bordered">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>MONTH</th>
                        <th>GROSS SALARY</th>
                        <th>DAYS WORKED</th>
                        <th>DAILY AVERAGE</th>
                    </tr>
                </thead>

                <tbody>

                    @php
                        $sn = 0;
                        $totalGross = 0;
                    @endphp

                    @foreach($earnings12 as $earning)

                        @php
                            $sn++;

                            $gross = (float) $earning->GrossSalary;

                            $rate = (float) $earning->Exchange_Rate;

                            $convertedSalary = $rate > 0
                                ? $gross / $rate
                                : 0;

                            $totalGross += $gross;
                        @endphp

                        <tr>
                            <td>{{ $sn }}</td>

                            <td>
                                {{ $earning->Dates }}
                            </td>

                            <td>
                                {{ number_format($convertedSalary, 2) }}
                            </td>

                            <td>
                                {{ $paymentType }}
                            </td>

                            <td>
                                {{ number_format(
                                    $rate > 0
                                        ? ($gross / $paymentType) / $rate
                                        : 0,
                                    2
                                ) }}
                            </td>
                        </tr>

                    @endforeach


                    {{-- MES ACTUAL --}}

                    @if(!$dayCompare)

                        <tr>

                            <td></td>

                            <td>
                                <strong>Current Month</strong>
                            </td>

                            <td>
                                {{ number_format(
                                    $currentMonth / $exchangeRate,
                                    2
                                ) }}
                            </td>

                            <td>
                                {{ $days }}
                            </td>

                            <td>
                                {{ number_format($dailyAverage, 2) }}
                            </td>

                        </tr>

                    @endif


                    {{-- TOTAL 12 MESES --}}

                    <tr class="table-secondary">

                        <td></td>

                        <td>
                            <strong>Total 12 Months</strong>
                        </td>

                        <td>
                            {{ number_format(
                                $total12 / $exchangeRate,
                                2
                            ) }}
                        </td>

                        <td>
                            {{ $totalWorkDays12 }}
                        </td>

                        <td>
                            {{ number_format($dailyAverage, 2) }}
                        </td>

                    </tr>


                    {{-- TOTAL 6 MESES --}}

                    <tr class="table-secondary">

                        <td></td>

                        <td>
                            <strong>Total 6 Months</strong>
                        </td>

                        <td>
                            {{ number_format(
                                $total6Month / $exchangeRate,
                                2
                            ) }}
                        </td>

                        <td>
                            {{ $totalWorkDays6 }}
                        </td>

                        <td>
                            {{ number_format(
                                $total6Average / $exchangeRate,
                                2
                            ) }}
                        </td>

                    </tr>


                    {{-- ULTIMO PERIODO --}}

                    <tr>

                        <td></td>

                        <td>
                            <strong>Last December</strong>
                        </td>

                        <td>
                            {{ number_format(
                                $netPay12 / $exchangeRate,
                                2
                            ) }}
                        </td>

                        <td></td>

                        <td></td>

                    </tr>

                </tbody>

            </table>

        </div>


        {{-- RESULTADOS --}}

        <hr>

        <div class="row">

            <div class="col-md-4">
                <h5>
                    AGUINALDO =
                    <strong>
                        {{ number_format($aguinaldo, 2) }}
                    </strong>
                </h5>
            </div>

            <div class="col-md-4">
                <h5>
                    VACATION DAYS =
                    <strong>
                        {{ number_format($vacationAmount, 2) }}
                    </strong>
                </h5>
            </div>

            <div class="col-md-4">
                <h5>
                    AVAILABLE DAYS =
                    <strong>
                    {{ number_format($totalDays, 2) }}
                    </strong>
                </h5>
            </div>

        </div>

        <br>

        <div class="row">

            <div class="col-md-4 offset-md-8">

                <h5>
                    DAYS ASKED =
                    <strong>{{ number_format($daysAsked, 2) }}</strong>
                </h5>

            </div>

        </div>


        {{-- DATOS PARA LIQUIDACION --}}

        @if($employeeRights == 'Right')

            <hr>

            <h5>NOTICE</h5>

            <input type="hidden" id="empid" value="{{ $empId }}">

            <input type="hidden" id="aguinaldo" value="{{ $aguinaldo }}">

            <input type="hidden" id="total6avg" value="{{ $total6Average }}">

            <input type="hidden" id="rightss" value="{{ $employeeRights }}">

            <input type="hidden" id="day" value="{{ $endingDate }}">

            <div class="row">

                <div class="col-md-6">

                    <label>Preaviso</label>

                    <select class="form-control select2"
                            id="preaviso">

                        <option value="" selected disabled>
                            Select Employee Preaviso
                        </option>

                        <option value="7">7 Days</option>

                        <option value="15">15 Days</option>

                        <option value="30">30 Days</option>

                    </select>

                </div>


                <div class="col-md-6">

                    <label>Unemployment / Cesantía</label>

                    <select class="form-control select2"
                            id="cesantia">

                        <option value="" selected disabled>
                            Select Employee Cesantia
                        </option>

                        <option value="7.0">3-6 Months (7 Days)</option>

                        <option value="14.0">6-12 Months (14 Days)</option>

                        <option value="20.5">1 year (20.5 Days)</option>

                        <option value="41.0">2 years (41.0 Days)</option>

                        <option value="61.5">3 years (61.5 Days)</option>

                        <option value="82.0">4 years (82.0 Days)</option>

                        <option value="102.5">5 years (102.5 Days)</option>

                        <option value="123.0">6 years (123.0 Days)</option>

                        <option value="143.5">7 years (143.5 Days)</option>

                        <option value="164.0">8 years (164.0 Days)</option>

                    </select>

                </div>

            </div>

        @endif


        {{-- COMENTARIOS --}}

        <hr>

        <div class="row">

            <div class="col-md-12">

                <label>Comments:</label>

                <textarea class="form-control"
                          id="completion_comment"
                          rows="5"></textarea>

            </div>

        </div>

        <br>

        <div class="text-center no-print">

            <button type="button"
                    class="btn btn-secondary"
                    onclick="printCompletionReport()">

                <i class="bx bx-printer"></i>
                Imprimir

            </button>

        </div>

    </div>

</section>
