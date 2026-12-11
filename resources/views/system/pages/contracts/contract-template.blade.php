<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MKATABA WA KUUZA/KUUZIANA KIWANJA</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

    <style>
        body {
            font-family: 'Times New Roman', serif;
            color: #000;
            line-height: 1.4;
            /* margin handled by @page for print */
        }

        /* Headings stay centered */
        .contract-header,
        .text-center,
        h2, h3, h4 {
            text-align: center;
        }

        .contract-header {
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 25px;
        }
        .section-title {
            font-weight: bold;
            text-decoration: underline;
            margin-top: 20px;
            margin-bottom: 10px;
        }
        .signature-section { margin-top: 40px; }
        .underline { text-decoration: underline; }

        /* Running text justified within the contract only */
        #contract-content p,
        #contract-content li {
            text-align: justify;
            text-justify: inter-word;
            hyphens: auto;
            word-break: normal;
            overflow-wrap: anywhere;
        }

        /* Keep underline blanks tidy even in justified lines */
        .blank-field,
        .blank-field-small,
        .date-field {
            display: inline-block;
            vertical-align: baseline;
            white-space: nowrap;       /* avoid odd breaks over blanks */
            border-bottom: 1px solid #000;
            margin: 0 5px;
        }
        .blank-field      { min-width: 200px; }
        .blank-field-small{ min-width: 100px; }
        .date-field       { min-width: 20px;  }

        .witness-section { margin-top: 30px; }
        ol { padding-left: 20px; }
        li { margin-bottom: 10px; }

        .page-break {
            page-break-before: always;
        }

        /* Optional: buttons styling (kept if you ever re-enable) */
        .btn-download {
            background: linear-gradient(to bottom, #28a745, #20c997);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-weight: bold;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        .btn-download:hover {
            background: linear-gradient(to bottom, #20c997, #28a745);
            transform: translateY(-2px);
            box-shadow: 0 6px 8px rgba(0, 0, 0, 0.15);
        }
        .button-container {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        /* Print polish */
        @page { size: A4; margin: 18mm; }
        @media print {
            body { background-color: #fff; margin: 0; }
            .contract-container { box-shadow: none; padding: 0; margin: 0; }
            .no-print { display: none !important; }
            .page-break { page-break-before: always; }
            /* reduce widows/orphans in justified paragraphs */
            #contract-content p, #contract-content li { orphans: 3; widows: 3; }
        }
    </style>
</head>
<body>
<div class="container">
    {{-- <div class="button-container no-print">
        <button class="btn btn-primary" onclick="window.print()">Print Contract</button>
        <button class="btn-download" onclick="downloadContract()">Download Contract as Image</button>
        <button class="btn btn-secondary" onclick="window.location.reload()">Clear Form</button>
    </div> --}}

    <div class="contract-container" id="contract-content">
        <h2 class="contract-header">MKATABA WA KUUZA/KUUZIANA KIWANJA</h2>
        <h4 class="text-center mb-5 mt-5">Kati ya</h4>

        <div class="text-center mb-5">
            <h4 class="text-uppercase">{{ @$owner->company_name }}</h4>
            <span class="blank-field"></span>
        </div>

        <h4 class="text-center mb-5 mt-5">Na</h4>

        <div class="text-center mb-5">
            <h4 class="text-uppercase">{{ @$booking->bookingUser->fname . ' ' . @$booking->bookingUser->lname }}</h4>
            <span class="blank-field"></span>
        </div>

        <div class="page-break"></div>

        <h3 class="contract-header">MKATABA WA KUNUNUA KIWANJA</h3>

        <p class="text-center">
            <strong>MKATABA HUU</strong> umefanywa Leo tarehe
            <span class="date-field">{{ date('d', strtotime(@$startDate->fully_paid_at)) }}</span>
            mwezi <span class="date-field">{{ date('m', strtotime(@$startDate->fully_paid_at)) }}</span>
            {{ date('Y', strtotime(@$startDate->fully_paid_at)) }}
        </p>

        <p class="text-center fw-semibold mt-3 mb-3">Baina ya</p>

        <p>
            <strong><span class="blank-field">{{ @$owner->company_name }}</span></strong>,
            wa <span class="blank-field">{{ @$owner->address }}</span>,
            kata ya <span class="blank-field">{{ @$owner->ward }}</span>
            wilaya ya <span class="blank-field">{{ @$owner->district }}</span>,
            mkoa wa <span class="blank-field">{{ @$owner->region }}</span>.
            SIMU: <span class="blank-field">{{ @$owner->phone_one }}</span>,
            (Ambaye katika Mkataba huu atajulikana na kutambulika kisheria kama
            <strong>"MUUZAJI"</strong>) Kwa upande mmoja;
        </p>

        <p class="text-center fw-semibold mt-3 mb-3">Na</p>

        <p>
            <strong>Ndugu <span class="blank-field">{{ @$booking->bookingUser->fname . ' ' . @$booking->bookingUser->lname }}</span></strong>,
            wa <span class="blank-field">{{ @$booking->bookingUser->address }}</span>,
            kata ya <span class="blank-field">{{ @$booking->bookingUser->ward }}</span>
            wilaya ya <span class="blank-field">{{ @$booking->bookingUser->district }}</span>,
            mkoa wa <span class="blank-field">{{ @$booking->bookingUser->region }}</span>.
            SIMU: <span class="blank-field">{{ @$booking->bookingUser->phone }}</span>,
            (Ambaye katika Mkataba huu atajulikana na kutambulika kisheria kama
            <strong>"MNUNUZI"</strong>) Kwa upande mwingine.
        </p>

        <p class="section-title text-center">AMBAPO</p>

        <p>
            Bila <strong>shuruti</strong> wala <strong>vitisho</strong> pande zote mbili zime ridhiana kwa masharti ya mkataba huu kwamba
            <strong>MUUZAJI</strong> ana nia thabiti ya kuuza kiwanja hicho, na
            <strong>MNUNUZI</strong> ana nia thabiti ya kununua kiwanja hicho.
        </p>

        <p class="section-title text-center">AMBAPO SASA INASHUHUDIWA KUWA:-</p>

        <ol>
            <li>
                <strong>MUUZAJI</strong> ni mmiliki halali wa kiwanja kilichopo eneo la
                <span class="blank-field">{{ optional($plot->plotArea)->address }}</span>, kata ya
                <span class="blank-field">{{ optional($plot->plotArea)->ward }}</span>, halmashauri
                <span class="blank-field">{{ optional($plot->plotArea)->district }}</span>, Mkoa wa
                <span class="blank-field">{{ optional($plot->plotArea)->region }}</span>
                Chenye ukubwa wa mita
                <span class="blank-field-small">{{ @$plot->size_north }}</span> (Kaskazini);
                <span class="blank-field-small">{{ @$plot->size_south }}</span> (Kusini);
                <span class="blank-field-small">{{ @$plot->size_east }}</span> (Mashariki);
                <span class="blank-field-small">{{ @$plot->size_west }}</span> (Magharibi)
            </li>

            <li>
                <strong>Mipaka yake ni kama ifuatavyo;</strong>
                <p><strong>Mashariki</strong> kimepakana na <span class="blank-field">{{ @$plot->boundary_east }}</span></p>
                <p><strong>Magharibi</strong> kimepakana na <span class="blank-field">{{ @$plot->boundary_west }}</span></p>
                <p><strong>Kaskazini</strong> kimepakana na <span class="blank-field">{{ @$plot->boundary_north }}</span></p>
                <p><strong>Kusini</strong> kimepakana na <span class="blank-field">{{ @$plot->boundary_south }}</span></p>
            </li>

            <div class="page-break"></div>
            <li>
                <strong>MUUZAJI</strong> anakubali kumuuzia kiwanja hicho <strong>MNUNUZI</strong> kwa bei ya
                <strong>shilingi za kitanzania
                    <span class="blank-field">
                        {{ number_format($booking->total_cost ?? (($booking->sqm_price ?? $priceStructure->price_per_sqm) * ($plot->size_sqm ?? 0)), 2) }}
                    </span>
                </strong>,
                (sema, <span class="blank-field">{{ $booking->total_cost_words }}</span>)
                ambapo mnunuzi analipa leo shilingi
                <span class="blank-field"><strong>{{ number_format($booking->total_cost ?? (($booking->sqm_price ?? $priceStructure->price_per_sqm) * ($plot->size_sqm ?? 0)), 2) }}</strong></span>
                kwa mara moja, na hadaiwi chochote/ anadaiwa shilingi
                <span class="blank-field"></span>, ambazo atalipa
                <span class="blank-field"></span> na <strong>MUUZAJI</strong> anakiri kupokea fedha zote zilizotolewa, kutoka kwa
                <strong>MNUNUZI</strong>.
            </li>

            <li>
                <strong>MUUZAJI</strong> anaahidi kuwa katika kutekeleza matakwa ya mkataba huu, kuanzia leo na kuendelea
                <strong>kiwanja</strong> hicho na <strong>vilivyomo</strong> vyote ni mali ya <strong>MNUNUZI</strong>
            </li>

            <li>
                <strong>MUUZAJI</strong> anamhakikishia <strong>MNUNUZI</strong> kuwa kiwanja hicho hakina madai yoyote wala mgogoro wowote
                na anaahidi kumlinda na kushughulikia kwa gharama zake mwenyewe endapo madai yoyote yatajitokeza
            </li>

            <li>Kwamba makubaliano haya ni ya kudumu na yatazibana pande zote mbili na hata warithi, ndugu na wawakilishi wao.</li>
            <li>Kwamba mkataba huu unalindwa na sheria za Tanzania zinazohusu mikataba pamoja na mabadiliko yake yatakayojitokeza kwa mujibu wa sheria za Tanzania.</li>
            <li>Kwamba endapo mgogoro wowote utajitokeza kati ya pande mbili basi mgogoro huo utatatuliwa kwa sheria za nchi zitakazo kuwepo wakati huo.</li>
        </ol>

        <p class="section-title">KWA KUSHUHUDIA pande zote mbili zinaweka sahihi zao Leo tarehe, mwezi na mwaka kama inavyoonekana hapa chini:</p>

        <div class="signature-section">
            <p><strong>MUUZAJI </strong></p>
            <p>UMESAINIWA na KUWASILISHWA</p>
            <p>Hapa <span class="blank-field-small"></span> na <span class="blank-field">{{ @$owner->company_name }}</span></p>
            <p>
                Ambaye ninamfahamu Leo tarehe
                <span class="date-field">{{ date('d', strtotime(@$startDate->fully_paid_at)) }}</span>,
                mwezi <span class="date-field">{{ date('m', strtotime(@$startDate->fully_paid_at)) }}</span>
                {{ date('Y', strtotime(@$startDate->fully_paid_at)) }}.
            </p>

            <p>MBELE YANGU:</p>
            <p>
                Jina: <span class="blank-field">{{ @$govWitness->name }}</span>
                Saini: <span class="blank-field"></span> <br>
                Wadhifa: <span class="blank-field">{{ @$govWitness->title }}</span>
            </p>
        </div>

        <div class="page-break"></div>

        <div class="signature-section">
            <strong>MNUNUZI</strong>
            <p>UMESAINIWA na KUWASILISHWA</p>
            <p>
                Hapa <span class="blank-field-small"></span> na
                <span class="blank-field">{{ @$booking->bookingUser->fname . ' ' . @$booking->bookingUser->lname }}</span>
            </p>
            <p>
                Ambaye ninamfahamu Leo tarehe
                <span class="date-field">{{ date('d', strtotime(@$startDate->fully_paid_at)) }}</span>,
                mwezi <span class="date-field">{{ date('m', strtotime(@$startDate->fully_paid_at)) }}</span>
                {{ date('Y', strtotime(@$startDate->fully_paid_at)) }}.
            </p>

            <p>MBELE YANGU:</p>
            <p>
                Jina: <span class="blank-field">{{ @$govWitness->name }}</span>
                Saini: <span class="blank-field"></span> <br>
                Wadhifa: <span class="blank-field">{{ @$govWitness->title }}</span>
            </p>
        </div>

        <p class="section-title">MKATABA HUU UMESHUHUDIWA PIA NA :</p>

        <div class="witness-section">
            <p class="section-title">MASHAHIDI WA MUUZAJI:</p>
            <ol>
                @if($localWitness->count())
                    @foreach($localWitness as $witness)
                        <li><span class="blank-field">{{ $witness->name }}</span> Sahihi: <span class="blank-field"></span></li>
                    @endforeach
                @else
                    <li><span class="blank-field"></span> Sahihi: <span class="blank-field"></span></li>
                    <li><span class="blank-field"></span> Sahihi: <span class="blank-field"></span></li>
                    <li><span class="blank-field"></span> Sahihi: <span class="blank-field"></span></li>
                @endif
            </ol>

            <p class="section-title">MASHAHIDI WA MNUNUZI:</p>
            <ol>
{{--                @if(optional($booking->bookingUser)->nextOfKins && $booking->bookingUser->nextOfKins->count())--}}
{{--                    @foreach($booking->bookingUser->nextOfKins as $nok)--}}
{{--                        <li><span class="blank-field">{{ @$nok->name }}</span> Sahihi: <span class="blank-field"></span></li>--}}
{{--                    @endforeach--}}
{{--                @else--}}
{{--                    <li><span class="blank-field"></span> Sahihi: <span class="blank-field"></span></li>--}}
{{--                    <li><span class="blank-field"></span> Sahihi: <span class="blank-field"></span></li>--}}
{{--                    <li><span class="blank-field"></span> Sahihi: <span class="blank-field"></span></li>--}}
{{--                @endif--}}
                <li><span class="blank-field"></span> Sahihi: <span class="blank-field"></span></li>
                <li><span class="blank-field"></span> Sahihi: <span class="blank-field"></span></li>
                <li><span class="blank-field"></span> Sahihi: <span class="blank-field"></span></li>
            </ol>

            <p>MBELE YANGU:</p>
            <p>
                Jina: <span class="blank-field">{{ @$govWitness->name }}</span>
                Saini: <span class="blank-field"></span> <br>
                Wadhifa: <span class="blank-field">{{ @$govWitness->title }}</span>
            </p>
        </div>
    </div>
</div>

{{-- <script>
    // Function to download the contract as an image
    function downloadContract() {
        html2canvas(document.getElementById('contract-content')).then(function(canvas) {
            const imageData = canvas.toDataURL('image/png');
            const link = document.createElement('a');
            link.href = imageData;
            link.download = 'mkataba_wa_kuuza_kiwanja.png';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        });
    }
</script> --}}
</body>
</html>
