<!DOCTYPE html>
<html lang="en">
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
            background-color: #f8f9fa;
            color: #000;
            line-height: 1.6;
            padding: 20px;
        }
        .contract-container {
            background-color: #fff;
            padding: 30px;
            margin: 20px auto;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            max-width: 800px;
        }
        .contract-header {
            text-align: center;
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
        .signature-section {
            margin-top: 40px;
        }
        .underline {
            text-decoration: underline;
        }
        .blank-field {
            display: inline-block;
            min-width: 200px;
            border-bottom: 1px solid #000;
            margin: 0 5px;
        }
        .blank-field-small {
            display: inline-block;
            min-width: 100px;
            border-bottom: 1px solid #000;
            margin: 0 5px;
        }
        .witness-section {
            margin-top: 30px;
        }
        ol {
            padding-left: 20px;
        }
        li {
            margin-bottom: 10px;
        }
        .page-break {
            page-break-before: always;
            padding-top: 40px;
            margin-top: 40px;
            border-top: 1px dashed #ccc;
        }
        @media print {
            body {
                background-color: #fff;
            }
            .contract-container {
                box-shadow: none;
                padding: 0;
                margin: 0;
            }
            .no-print {
                display: none;
            }
            .page-break {
                page-break-before: always;
                padding-top: 0;
                margin-top: 0;
                border-top: none;
            }
        }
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
    </style>
</head>
<body>
<div class="container">
    <div class="button-container">
        <button class="btn btn-primary" onclick="window.print()">Print Contract</button>
        <button class="btn-download" onclick="downloadContract()">Download Contract as Image</button>
        <button class="btn btn-secondary" onclick="window.location.reload()">Clear Form</button>
    </div>

    <div class="contract-container" id="contract-content">
        <h2 class="contract-header">MKATABA WA KUUZA/KUUZIANA KIWANJA</h2>
        <h4 class="text-center mb-5 mt-5">Kati ya</h4>

        <div class="text-center mb-5">
            <span class="blank-field"></span>
        </div>

        <h4 class="text-center mb-5 mt-5">Na</h4>

        <div class="text-center mb-5">
            <span class="blank-field"></span>
        </div>

        <div class="page-break"></div>

        <h3 class="contract-header">MKATABA WA KUNUNUA KIWANJA</h3>

        <p class="text-center"><strong>MKATABA HUU</strong> umefanywa Leo tarehe <span class="blank-field-small"></span> mwezi <span class="blank-field-small"></span> 2018</p>

        <p>Baina ya</p>

        <p><strong>Ndugu <span class="blank-field"></span></strong>, wa <span class="blank-field"></span>, kata ya <span class="blank-field"></span> wilaya ya <span class="blank-field"></span>, mkoa wa <span class="blank-field"></span>. SIMU: <span class="blank-field"></span>, (Ambaye katika Mkataba huu atajulikana na kutambulika kisheria kama <strong>"MUUZAJI"</strong>) Kwa upande mmoja;</p>

        <p>Na</p>

        <p><strong>Ndugu <span class="blank-field"></span></strong>, wa <span class="blank-field"></span>, kata ya wilaya ya <span class="blank-field"></span>, mkoa wa <span class="blank-field"></span>. SIMU: <span class="blank-field"></span>, (Ambaye katika Mkataba huu atajulikana na kutambulika kisheria kama <strong>"MNUNUZI"</strong>) Kwa upande mwingine.</p>

        <p class="section-title">AMBAPO</p>

        <p>Bila <strong>shuruti</strong> wala <strong>vitisho</strong> pande zote mbili zime ridhiana kwa masharti ya mkataba huu kwamba <strong>MUUZAJI</strong> ana nia thabiti ya kuuza kiwanja hicho, na <strong>MNUNUZI</strong> ana nia thabiti ya kununua kiwanja hicho.</p>

        <p class="section-title">AMBAPO SASA INASHUHUDIWA KUWA:-</p>

        <ol>
            <li><strong>MUUZAJI</strong> ni mmiliki halali wa kiwanja kilichopo eneo la <span class="blank-field"></span>, kata ya <span class="blank-field"></span>, halmashauri <span class="blank-field"></span>, Mkoa wa <span class="blank-field"></span> Chenye ukubwa wa mita <span class="blank-field-small"></span> (Kaskazini); <span class="blank-field-small"></span> (Kusini); <span class="blank-field-small"></span> (Mashariki); <span class="blank-field-small"></span> (Magharibi)</li>

            <li><strong>Mipaka yake ni kama ifuatavyo;</strong>
                <p><strong>Mashariki</strong> kimepakana na <span class="blank-field"></span></p>
                <p><strong>Magharibi</strong> kimepakana na <span class="blank-field"></span></p>
                <p><strong>Kaskazini</strong> kimepakana na <span class="blank-field"></span></p>
                <p><strong>Kusini</strong> kimepakana na <span class="blank-field"></span></p>
            </li>

            <li><strong>MUUZAJI</strong> anakubali kumuuzia kiwanja hicho <strong>MNUNUZI</strong> kwa bei ya <strong>shilingi za kitanzania <span class="blank-field"></span></strong>, (sema, <span class="blank-field"></span>) ambapo mnunuzi analipa leo shilingi <span class="blank-field"></span> kwa mara moja, na hadaiwi chochote/ anadaiwa shilingi <span class="blank-field"></span>, ambazo atalipa <span class="blank-field"></span> na <strong>MUUZAJI</strong> anakiri kupokea fedha zote zilizotolewa, kutoka kwa <strong>MNUNUZI</strong>.</li>

            <li><strong>MUUZAJI</strong> anaahidi kuwa katika kutekeleza matakwa ya mkataba huu, kuanzia leo na kuendelea <strong>kiwanja</strong> hicho na <strong>vilivyomo</strong> vyote ni mali ya <strong>MNUNUZI</strong></li>

            <li><strong>MUUZAJI</strong> anamhakikishia <strong>MNUNUZI</strong> kuwa kiwanja hicho hakina madai yoyote wala mgogoro wowote na anaahidi kumlinda na kushughulikia kwa gharama zake mwenyewe endapo madai yoyote yatajitokeza</li>

            <li>Kwamba makubaliano haya ni ya kudumu na yatazibana pande zote mbili na hata warithi, ndugu na wawakilishi wao.</li>

            <li>Kwamba mkataba huu unalindwa na sheria za Tanzania zinazohusu mikataba pamoja na mabadiliko yake yatakayojitokeza kwa mujibu wa sheria za Tanzania.</li>

            <li>Kwamba endapo mgogoro wowote utajitokeza kati ya pande mbili basi mgogoro huo utatatuliwa kwa sheria za nchi zitakazo kuwepo wakati huo.</li>
        </ol>

        <p class="section-title">KWA KUSHUHUDIA pande zote mbili zinaweka sahihi zao Leo tarehe, mwezi na mwaka kama inavyoonekana hapa chini:</p>

        <div class="signature-section">
            <strong>MUUZAJI</strong></p>
            <p>UMESAINIWA na KUWASILISHWA ...................................</p>
            <p>Hapa <span class="blank-field-small"></span> na <span class="blank-field"></span>
            <p>Ambaye ninamfahamu Leo tarehe <span class="blank-field-small"></span></p>
            <p>Mwezi <span class="blank-field"></span> 2018.</p>

            <p>MBELE YANGU:</p>
            <p>Jina: ANNA KAMANZI Saini: <span class="blank-field"></span> Wadhifa: <span class="blank-field"></span></p>
        </div>

        <div class="signature-section">
            <p>UMESAINIWA na KUWASILISHWA ........................................</p>
            <p>Hapa <span class="blank-field-small"></span> na <span class="blank-field"></span> <strong>MNUNUZI</strong></p>
            <p>Ambaye ninamfahamu Leo tarehe <span class="blank-field-small"></span></p>
            <p>Mwezi <span class="blank-field"></span> 2018.</p>

            <p>MBELE YANGU:</p>
            <p>Jina: <span class="blank-field"></span> Saini: <span class="blank-field"></span> Wadhifa: <span class="blank-field"></span></p>
        </div>

        <p class="section-title">MKATABA HUU UMESHUHUDIWA PIA NA :</p>

        <div class="witness-section">
            <p class="section-title">MASHAHIDI WA MUUZAJI:</p>
            <ol>
                <li><span class="blank-field"></span> Sahihi: <span class="blank-field"></span></li>
                <li><span class="blank-field"></span> Sahihi: <span class="blank-field"></span></li>
                <li><span class="blank-field"></span> Sahihi: <span class="blank-field"></span></li>
            </ol>

            <p class="section-title">MASHAHIDI WA MNUNUZI:</p>
            <ol>
                <li><span class="blank-field"></span> Sahihi: <span class="blank-field"></span></li>
                <li><span class="blank-field"></span> Sahihi: <span class="blank-field"></span></li>
                <li><span class="blank-field"></span> Sahihi: <span class="blank-field"></span></li>
            </ol>

            <p>MBELE YANGU:</p>
            <p>Jina: <span class="blank-field"></span> Saini: <span class="blank-field"></span> Wadhifa: <span class="blank-field"></span></p>
        </div>
    </div>
</div>

<script>
    // Function to download the contract as an image
    function downloadContract() {
        // Use html2canvas to capture the contract content
        html2canvas(document.getElementById('contract-content')).then(function(canvas) {
            // Convert canvas to image data URL
            const imageData = canvas.toDataURL('image/png');

            // Create a temporary link element
            const link = document.createElement('a');
            link.href = imageData;
            link.download = 'mkatalaba_wa_kuuza_kiwanja.png';

            // Trigger the download
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        });
    }
</script>
</body>
</html>
