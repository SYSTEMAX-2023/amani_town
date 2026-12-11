<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>403 Forbidden — Access Denied</title>

    <style>
        :root {
            --brand-blue: #244f9b;
            --accent: #0b63d6;
            --muted: #6b7280;
            --page-bg: linear-gradient(180deg, #f7fbff 0%, #f2f6fb 100%);
        }

        body {
            margin: 0;
            font-family: Inter, sans-serif;
            background: var(--page-bg);
            color: #0f172a;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .wrapper {
            max-width: 900px;
            width: 100%;
            display: grid;
            grid-template-columns: 350px 1fr;
            gap: 30px;
            align-items: center;
        }

        /* Left Side (Brand Section) */
        .brand-box {
            background: rgba(36,79,155,0.05);
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.07);
        }

        .brand-box img {
            width: 150px;
            height: auto;
            display: block;
            margin-bottom: 16px;
        }

        .brand-box p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.5;
        }

        /* Right Side (Message Section) */
        .card {
            background: #fff;
            border-radius: 16px;
            padding: 32px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.08);
        }

        .eyebrow {
            background: rgba(11,99,214,0.1);
            color: var(--accent);
            display: inline-block;
            padding: 6px 14px;
            border-radius: 999px;
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 12px;
        }

        h1 {
            margin-top: 0;
            font-size: 28px;
            color: #071233;
        }

        .desc {
            margin: 0 0 20px;
            color: #334155;
            line-height: 1.6;
            font-size: 15px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            padding: 10px 20px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
        }

        .btn-primary {
            background: var(--brand-blue);
            color: #fff;
            margin-right: 10px;
        }

        .btn-outline {
            border: 1px solid rgba(36,79,155,0.3);
            color: var(--brand-blue);
        }

        .hint {
            margin-top: 10px;
            font-size: 13px;
            color: var(--muted);
        }

        @media (max-width: 850px) {
            .wrapper {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<div class="wrapper">

    <!-- Left / Branding -->
    <div class="brand-box">
        <img src="{{ asset('assets/images/umati-logo.png') }}" alt="Umati Logo">

        <p>
            For Choice and Opportunities — A branded access control screen for secure modules.
        </p>

        <p style="margin-top:20px; font-size:13px;">
            Need assistance? Contact: <strong>support@umati.or.tz</strong>
        </p>

        <p style="margin-top:40px; font-size:12px; color:var(--muted);">
            © {{ date('Y') }} Umati. All rights reserved.
        </p>
    </div>

    <!-- Right / Message -->
    <div class="card">
        <div class="eyebrow">403 — Access Denied</div>

        <h1>You don’t have permission to view this page</h1>

        <p class="desc">
            Your account does not have the required role or permission to access this resource.
            If you believe this is an error, contact your system administrator.
        </p>

        <a href="javascript:;" class="btn btn-primary" onclick="history.back()">Go Back</a>
        <a href="{{ url('/') }}" class="btn btn-primary">Go to Home</a>
{{--        <a href="mailto:support@umati.or.tz" class="btn btn-outline">Contact Support</a>--}}

        <p class="hint">Tip: Try using an account with higher privileges.</p>
    </div>

</div>

</body>
</html>
