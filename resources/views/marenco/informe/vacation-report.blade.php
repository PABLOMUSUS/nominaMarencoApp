
<div class="content-body">

    <section class="card">

        <div id="invoice-template" class="card-body printableArea">

            <div class="row pt-2">

                <div class="col-md-6 col-sm-12 text-center text-md-left">

                    <ul class="px-0 list-unstyled" style="color: black">

                        <li><b>{{ $companyName }}</b></li>

                        <li><b>ACCIÓN DE PERSONAL</b></li>

                        <li><b>DISFRUTE DE VACACIONES</b></li>

                    </ul>

                </div>

            </div>

            <hr>

            <div class="pt-2">

                <div class="table-responsive col-sm-12">

                    <table class="table">

                        <thead>
                            <tr>
                                <th>CÓDIGO:</th>
                                <th>{{ $empId }}</th>

                                <th class="text-right">NOMBRE:</th>

                                <th class="text-right">
                                    {{ $firstName }} {{ $lastName }}
                                </th>
                            </tr>
                        </thead>

                        <thead>
                            <tr>
                                <th>PAÍS:</th>
                                <th>{{ $country }}</th>

                                <th class="text-right">DEPARTAMENTO:</th>

                                <th class="text-right">
                                    {{ $department }}
                                </th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($vacations as $vacation)

                                @php
                                    $enjoyDate = $vacation->Enjoy_Date;

                                    $fromDate = \Carbon\Carbon::parse(
                                        substr($enjoyDate, 0, 10)
                                    )->format('d/m/Y');

                                    $toDate = \Carbon\Carbon::parse(
                                        substr($enjoyDate, 11, 10)
                                    )->format('d/m/Y');
                                @endphp

                                <tr>
                                    <th scope="row">DÍAS SOLICITADOS:</th>

                                    <td class="text-right">
                                        {{ $vacation->Days_Asked }}
                                    </td>

                                    <td colspan="2"></td>
                                </tr>

                                <tr>
                                    <th scope="row">DESDE:</th>

                                    <td class="text-right">
                                        {{ $fromDate }}
                                    </td>

                                    <th class="text-right">HASTA:</th>

                                    <td class="text-right">
                                        {{ $toDate }}
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="4" class="text-center">
                                        No hay registros de vacaciones.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

            <center>

                <div class="row">

                    <div class="col-md-6">
                        <b>DÍAS DISPONIBLES: {{ $available }}</b>
                    </div>

                    <div class="col-md-6">
                        <b>TOTAL DE DÍAS SOLICITADOS: {{ $dayAsked }}</b>
                    </div>

                </div>

            </center>

            <div class="row">

                <div class="col-md-7 col-sm-12 text-center text-md-left">

                    <br><br><br>

                    <table class="table table-borderless table-sm">

                        <tbody>
                            <tr>
                                <td>______________________________________</td>
                            </tr>

                            <tr>
                                <td>Firma del jefe inmediato</td>
                            </tr>
                        </tbody>

                    </table>

                </div>

                <div class="col-md-5 col-sm-12">

                    <br><br><br>

                    <table class="table table-borderless table-sm">

                        <tbody>
                            <tr>
                                <td>______________________________________</td>
                            </tr>

                            <tr>
                                <td>Firma del empleado</td>
                            </tr>
                        </tbody>

                    </table>

                </div>

            </div>

        </div>

        <div class="col-md-12 col-sm-12 text-center">

            <button type="button"
                    class="btn btn-danger btn-lg my-1"
                    onclick="printVacationReport()">

                <i class="la la-print"></i> Imprimir

            </button>

        </div>

    </section>

</div>
