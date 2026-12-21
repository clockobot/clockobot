{{-- Tables and inline styles on purpose: mail clients ignore almost everything else. --}}
@php
    $text = "'Red Hat Text', -apple-system, 'Segoe UI', Helvetica, Arial, sans-serif";
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <meta name="supported-color-schemes" content="light dark">
    <title>{{ $title }}</title>
    <style>
        @media (prefers-color-scheme: dark) {
            .page { background: #12191f !important; }
            .card { background: #171f26 !important; border-color: #2b3843 !important; }
            .ink { color: #e6f3fc !important; }
            .muted { color: #98bdd7 !important; }
            .link { color: #6ee7b7 !important; }
            .soft { background: #213b3a !important; }
            .rule { border-color: #2b3843 !important; }
        }
        @media (max-width: 480px) {
            .card-pad { padding: 28px 22px !important; }
        }
    </style>
</head>
<body class="page" style="margin:0;padding:0;background:#f6f7f7;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" class="page" style="background:#f6f7f7;">
        <tr>
            <td align="center" style="padding:32px 16px;">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;">
                    <tr>
                        <td class="card card-pad" style="background:#ffffff;border:1px solid #e4e8e8;border-radius:16px;padding:32px 40px 34px;font-family:{{ $text }};font-size:16px;line-height:1.55;">
                            <table role="presentation" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td style="padding-right:10px;"><img src="{{ asset('images/mascot/head-email.png') }}" width="40" height="33" alt="" style="display:block;border:0;"></td>
                                    <td class="ink" style="color:#171f26;font-size:19px;font-weight:700;">{{ config('app.name') }}</td>
                                </tr>
                            </table>

                            @isset($mascot)
                                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-top:20px;">
                                    <tr><td align="center" class="soft" style="background:#e4f4f1;border-radius:12px;padding:20px 0 16px;"><img src="{{ asset('images/mascot/clockobot-email.png') }}" width="204" height="200" alt="{{ __('ui.mascot') }}" style="display:block;border:0;"></td></tr>
                                </table>
                            @endisset

                            <h1 class="ink" style="margin:26px 0 20px;color:#171f26;font-size:25px;line-height:1.25;font-weight:600;">{{ $title }}</h1>
                            <p class="ink" style="margin:0 0 20px;color:#171f26;">{{ __('mail.hello', ['name' => $name]) }}</p>
                            <p class="ink" style="margin:0 0 24px;color:#171f26;">{{ $body }}</p>

                            <table role="presentation" cellpadding="0" cellspacing="0">
                                <tr><td bgcolor="#4fc1b5" style="border-radius:9px;"><a href="{{ $url }}" style="display:inline-block;padding:14px 24px;color:#ffffff;font-family:{{ $text }};font-size:15px;font-weight:600;text-decoration:none;">{{ $action }}</a></td></tr>
                            </table>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-top:24px;">
                                <tr>
                                    <td class="rule muted" style="border-top:1px solid #e4e8e8;padding-top:18px;color:#56636b;font-size:14px;line-height:1.5;">
                                        <p style="margin:0 0 10px;">{{ $note }}</p>
                                        <p style="margin:0;">{{ __('mail.fallback') }}<br><a href="{{ $url }}" class="link" style="color:#0b6f66;word-break:break-all;">{{ $url }}</a></p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr><td align="center" class="muted" style="padding-top:20px;color:#56636b;font-family:{{ $text }};font-size:13px;">{{ __('mail.footer') }}</td></tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
