
<style>
    .salary-letter {
        background: #fff;
        max-width: 1000px;
        margin: 20px auto;
        padding: 50px 60px;
        border: 1px solid #e5e5e5;
        box-shadow: 0 3px 15px rgba(0,0,0,.08);
        color: #333;
        font-family: Arial, sans-serif;
    }

    .salary-letter .company-header {
        border-bottom: 2px solid #34495e;
        padding-bottom: 20px;
        margin-bottom: 35px;
    }

    .salary-letter .company-logo {
        width: 100px;
        height: 100px;
        object-fit: contain;
    }

    .salary-letter .letter-title {
        text-align: center;
        font-size: 24px;
        font-weight: bold;
        letter-spacing: 1px;
        margin: 35px 0;
        color: #263746;
    }

    .salary-letter .letter-content {
        font-size: 15px;
        line-height: 2;
        text-align: justify;
    }

    .salary-letter .salary-table {
        margin-top: 35px;
        margin-bottom: 35px;
    }

    .salary-letter .salary-table th {
        background: #34495e;
        color: #fff;
    }

    .salary-letter .salary-table td,
    .salary-letter .salary-table th {
        padding: 13px;
    }

    .salary-letter .net-income {
        font-weight: bold;
        background: #f1f5f8;
    }

    .salary-letter .signature {
        margin-top: 100px;
        text-align: center;
    }

    .salary-letter .signature-line {
        width: 280px;
        border-top: 1px solid #333;
        margin: 0 auto 10px;
    }

    .salary-letter .company-footer {
        border-top: 1px solid #ddd;
        margin-top: 50px;
        padding-top: 20px;
        text-align: center;
        font-size: 12px;
        color: #777;
    }

    @media print {
        body * {
            visibility: hidden;
        }

        #salaryLetter,
        #salaryLetter * {
            visibility: visible;
        }

        #salaryLetter {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            max-width: none;
            margin: 0;
            padding: 20px;
            box-shadow: none;
            border: none;
        }

        .no-print {
            display: none !important;
        }

        .salary-letter .salary-table th {
            background: #34495e !important;
            color: white !important;
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }
    }
</style>

<div class="salary-letter" id="salaryLetter">

    {{-- ENCABEZADO --}}
    <div class="row align-items-center company-header">

        <div class="col-md-3 text-center">

            <img
                src="{{ asset('app-assets/images/'.$company_logo) }}"
                class="company-logo"
                alt="Logo"
            >

        </div>

        <div class="col-md-9">

            <h5><strong>{{ $company_name }}</strong></h5>

            <p class="mb-1">{{ $company_id }}</p>
            <p class="mb-1">{{ $company_address }}</p>
            <p class="mb-0">{{ $company_phone }}</p>

        </div>

    </div>

    {{-- TITULO --}}
    <h2 class="letter-title">
        CONSTANCIA SALARIAL
    </h2>

    {{-- CUERPO --}}
    <div class="letter-content">

        <p>
            Por medio de la presente, la empresa
            <strong>{{ $company_name }}</strong>,
            hace constar que {{ $gender }}
            <strong>{{ $fname }} {{ $lname }}</strong>,
            identificado(a) con documento número
            <strong>{{ $emp_id }}</strong>,
            labora para nuestra empresa desempeñando
            el cargo de <strong>{{ $position }}</strong>,
            desde el día
            <strong>{{ $day }} de {{ $monthName }} de {{ $year }}</strong>.
        </p>

        <p>
            Asimismo, hacemos constar que percibe un
            salario mensual bruto de
            <strong>
                {{ $current }}{{ number_format($salary, 2) }}
                {{ $currencyname }}
            </strong>.
        </p>

        <p>
            A continuación, se presenta el detalle de sus ingresos:
        </p>

    </div>

    {{-- TABLA SALARIAL --}}
    <div class="table-responsive salary-table">

        <table class="table table-bordered">

            <thead>
                <tr>
                    <th>Concepto</th>
                    <th class="text-right">Monto</th>
                </tr>
            </thead>

            <tbody>

                <tr>
                    <td>Salario mensual bruto</td>

                    <td class="text-right">
                        {{ $current }}{{ number_format($salary, 2) }}
                    </td>
                </tr>

                <tr>
                    <td>
                        Seguridad Social ({{ $sos_rate }}%)
                    </td>

                    <td class="text-right">
                        {{ $current }}{{ number_format($totalsos, 2) }}
                    </td>
                </tr>

                <tr class="net-income">

                    <td>Salario mensual neto</td>

                    <td class="text-right">
                        {{ $current }}{{ number_format($total, 2) }}
                    </td>

                </tr>

            </tbody>

        </table>

    </div>

    {{-- FECHA Y LUGAR --}}
    <div class="letter-content">

        <p>
            Dada en {{ $city }}, a los
            {{ $today->format('d') }} días del mes de
            {{ $today->translatedFormat('F') }} del año
            {{ $today->format('Y') }}.
        </p>

        <p>
            Extendemos la presente constancia a solicitud
            del interesado para los usos que estime convenientes.
        </p>

    </div>

    {{-- FIRMA --}}
    <div class="signature">

        <div class="signature-line"></div>

        <h6>
            <strong>{{ $signatory }}</strong>
        </h6>

        <p class="text-muted">
            {{ $signatureposition }}
        </p>

    </div>

    {{-- PIE DE PAGINA --}}
    <div class="company-footer">

        <strong>
            {{ strtoupper($company_web) }}
        </strong>

        <p class="mb-0">
            {{ strtoupper($company_address) }}
            | {{ strtoupper($company_phone) }}
        </p>

    </div>

</div>

{{-- BOTON IMPRIMIR --}}
<div class="text-center mt-3 mb-4 no-print">

    <button
        type="button"
        class="btn btn-danger btn-lg"
        onclick="window.print()"
    >
        <i class="la la-print"></i>
        Imprimir Constancia
    </button>

</div>
