@extends('emails.layout')

@section('title', $offerSubject)

@section('preheader', 'Penawaran resmi aplikasi kasir laundry Kucira untuk ' . $lead->laundry_name)

@section('content')
    <div style="color: #16211F; font-size: 15px; line-height: 1.7; margin-bottom: 24px;">
        {!! nl2br(e($offerMessage)) !!}
    </div>

    @if($plan)
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #FAF8F4; border: 1px solid #E2DDD2; border-radius: 10px; margin-bottom: 24px;">
        <tr>
            <td style="padding: 20px 22px;">
                <div style="font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: #B45309; margin-bottom: 6px;">
                    Rekomendasi Paket
                </div>
                <div style="font-size: 20px; font-weight: 800; color: #0F5257; margin-bottom: 4px;">
                    {{ $plan->name }}
                </div>
                <div style="font-size: 18px; font-weight: 700; color: #16211F; margin-bottom: 12px;">
                    @if((float) $plan->price == 0)
                        Gratis (Trial 14 Hari)
                    @else
                        Rp {{ number_format((float) $plan->price, 0, ',', '.') }}
                        <span style="font-size: 13px; font-weight: 500; color: #475552;">/ {{ $plan->interval === 'yearly' ? 'tahun' : 'bulan' }}</span>
                    @endif
                </div>
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom: 10px; font-size: 13px; color: #475552;">
                    <tr>
                        <td style="padding: 2px 0;">Outlet: <strong style="color: #16211F;">{{ $plan->max_outlets === 0 ? 'Unlimited' : $plan->max_outlets }}</strong></td>
                        <td style="padding: 2px 0;">User/Kasir: <strong style="color: #16211F;">{{ $plan->max_users === 0 ? 'Unlimited' : $plan->max_users }}</strong></td>
                        <td style="padding: 2px 0;">Transaksi/bln: <strong style="color: #16211F;">{{ $plan->max_transactions_monthly === 0 ? 'Unlimited' : number_format($plan->max_transactions_monthly, 0, ',', '.') }}</strong></td>
                    </tr>
                </table>
                @if(is_array($plan->features) && count($plan->features) > 0)
                <ul style="margin: 10px 0 0 0; padding-left: 18px; color: #334155; font-size: 13px; line-height: 1.65;">
                    @foreach($plan->features as $feature)
                    <li style="margin-bottom: 3px;">{{ $feature }}</li>
                    @endforeach
                </ul>
                @endif
            </td>
        </tr>
    </table>
    @endif

    @if($includeTrialCta)
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin: 26px 0 20px 0;">
        <tr>
            <td align="center">
                <a href="{{ route('register.show') }}"
                   style="display: inline-block; background-color: #0F5257; color: #FAF8F4; text-decoration: none; font-size: 15px; font-weight: 700; padding: 14px 28px; border-radius: 8px;">
                    Coba Gratis 14 Hari Sekarang
                </a>
            </td>
        </tr>
    </table>
    <p style="margin: 0 0 12px 0; font-size: 12px; color: #52605D; text-align: center;">
        Tautan pendaftaran: <a href="{{ route('register.show') }}" style="color: #0F5257; text-decoration: underline;">{{ route('register.show') }}</a>
    </p>
    <p style="margin: 0; font-size: 12px; color: #52605D; text-align: center;">
        Atau konsultasi langsung via WhatsApp:
        <a href="https://wa.me/6285261722232" style="color: #0F5257; font-weight: 700; text-decoration: none;">085261722232</a>
    </p>
    @endif
@endsection
