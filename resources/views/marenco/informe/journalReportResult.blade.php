
<div class="card mt-4">

    <div class="card-body">

        <div id="journal-report-print">

            <div class="text-center mb-4">

                <h4>
                    <b>
                        Journal Report For:
                        {{ \Carbon\Carbon::parse($date)->format('d F, Y') }}
                        -
                        {{ \Carbon\Carbon::parse($endDate)->format('d F, Y') }}
                    </b>
                </h4>

            </div>

            <div class="table-responsive">

                <table class="table table-striped table-bordered">

                    <thead>

                        <tr>
                            <th>S/N</th>
                            <th>Accounting Code</th>
                            <th>Accounting Name</th>
                            <th class="text-right">Debits</th>
                            <th class="text-right">Credits</th>
                        </tr>

                    </thead>

                    <tbody>

                        @foreach($journalRows as $index => $row)

                            <tr>

                                <td>{{ $index + 1 }}</td>

                                <td>
                                    {{ $row['accounting_code'] }}
                                </td>

                                <td>
                                    {{ $row['accounting_name'] }}
                                </td>

                                <td class="text-right">

                                    @if($row['debit'] != 0)
                                        {{ number_format($row['debit'], 2) }}
                                    @endif

                                </td>

                                <td class="text-right">

                                    @if($row['credit'] != 0)
                                        {{ number_format($row['credit'], 2) }}
                                    @endif

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                    <tfoot>

                        <tr>

                            <th colspan="3" class="text-right">
                                TOTAL:
                            </th>

                            <th class="text-right">
                                {{ number_format($totalDebit, 2) }}
                            </th>

                            <th class="text-right">
                                {{ number_format($totalCredit, 2) }}
                            </th>

                        </tr>

                    </tfoot>

                </table>

            </div>

        </div>

        <div class="row mt-3 no-print">

            <div class="col-md-12 text-center">

                <button
                    type="button"
                    class="btn btn-danger btn-lg"
                    onclick="printJournalReport()">

                    <i class="bx bx-printer"></i>
                    Imprimir

                </button>

            </div>

        </div>

    </div>

</div>
