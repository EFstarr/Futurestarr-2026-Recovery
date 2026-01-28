@extends('layouts.talent')

@section('title', 'Purchase Commercial Ads | FutureStarr')

@section('content')
@vite([
  'resources/css/pages/seller-commercial-purchase.css',
  'resources/js/pages/seller-commercial-purchase.js'
])

<div class="fs-seller-shell">
  <header id="seller-header">
    <div id="sub-header" class="container-fluid">
      <div class="row">
        <div class="col-sm-12 top-cls top-cls-l"></div>
      </div>
    </div>
  </header>

  <section class="buyer-con-section">
    <div class="container">
      <div class="row">
        @include('frontend.sidebar.seller')

        <div class="col-md-8 col-sm-8 col-xs-12">
          <div class="buyer-form commercial-sec update fs-card fs-card--pad">

            <div class="fs-card__header">
              <div>
                <h1 class="fs-title">Purchase Commercial Ads</h1>
                <p class="fs-subtitle">Choose a plan and complete checkout.</p>
              </div>

              <div class="fs-actions">
                <a href="{{ route('seller.index') }}"
                   class="fs-btn fs-btn--ghost"
                   title="Go Back">
                  <i class="ti-arrow-left" aria-hidden="true"></i>
                  <span>Back</span>
                </a>
              </div>
            </div>

            <div class="row new-update">
              @if(!empty($plans) && count($plans) > 0)
                @foreach($plans as $plan)
                  @php
                    $planId = $plan->id ?? null;
                    $planName = $plan->plan_name ?? 'Plan';
                    $planDesc = $plan->description ?? '';
                    $planPrice = $plan->price ?? '0.00';
                    $checkoutModalId = "checkout-plan-{$planId}";
                    $redirectModalId = "paypalRedirectModal";
                  @endphp

                  <div class="col-md-4 col-sm-4 col-xs-12">
                    <div class="dash-box-sec commercila update fs-plan-card">
                      <div class="img-box">
                        <h4>{{ $planName }}</h4>
                        <p>{{ $planDesc }}</p>
                        <h2>${{ $planPrice }}</h2>

                        <a href="javascript:void(0)"
                           class="fs-link-btn"
                           data-toggle="modal"
                           data-target="#{{ $checkoutModalId }}">
                          Buy Now
                        </a>
                      </div>
                    </div>
                  </div>

                  {{-- Checkout Modal --}}
                  <div class="modal fade trophy-mod"
                       id="{{ $checkoutModalId }}"
                       role="dialog"
                       aria-hidden="true">
                    <div class="modal-dialog">
                      <div class="modal-content checkout">
                        <div class="modal-header">
                          <button type="button" class="close" data-dismiss="modal">×</button>
                          <h4 class="modal-title">Checkout</h4>
                        </div>

                        <div class="modal-body">
                          <div class="table-responsive">
                            <table class="table table-striped">
                              <thead>
                                <tr>
                                  <th>Plan</th>
                                  <th>Details</th>
                                  <th>Price</th>
                                </tr>
                              </thead>
                              <tbody>
                                <tr style="height: 150px;">
                                  <td>{{ $planName }}</td>
                                  <td>{{ $planDesc }}</td>
                                  <td>${{ $planPrice }}</td>
                                </tr>
                                <tr>
                                  <td style="border-bottom:1px solid #ddd;"></td>
                                  <td style="border-bottom:1px solid #ddd;">Grand Total</td>
                                  <td style="border-bottom:1px solid #ddd;">${{ $planPrice }}</td>
                                </tr>
                              </tbody>
                            </table>
                          </div>
                        </div>

                        <div class="modal-footer">
                          {{-- Keep your existing legacy payment link (optional) --}}
                          @if($planId)
                            <a class="fs-text-link"
                               href="{{ url('/seller/commercial-ads/payment/'.Crypt::encryptString($planId)) }}">
                              Click for Ads Payment
                            </a>
                          @endif

                          {{-- PayPal form (canonical) --}}
                          <form action="{{ route('paypal') }}" method="POST" class="fs-paypal-form">
                            @csrf
                            <input type="hidden" name="amount" value="{{ $planPrice }}">
                            <input type="hidden" name="plan_id" value="{{ $planId }}">
                            <input type="hidden" name="title" value="{{ $planName }}">
                            <input type="hidden" name="quantity" value="1">

                            <input
                              class="paypal fs-paypal-btn"
                              type="image"
                              name="submit"
                              value="submit"
                              width="300"
                              src="{{ asset('assets/images/seller/checkout-paypal.png') }}"
                              alt="Pay with PayPal"
                              data-action="paypal-submit"
                              data-redirect-modal="#{{ $redirectModalId }}"
                              data-close-modal="#{{ $checkoutModalId }}"
                            >
                          </form>
                        </div>
                      </div>
                    </div>
                  </div>
                @endforeach
              @else
                <div class="col-md-12">
                  <div class="alert alert-info" role="alert">No plans available right now.</div>
                </div>
              @endif

              {{-- Custom package message (FIXED: no nested forms) --}}
              <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="img-box message-sec">
                  <div class="md-form">
                    <label for="custom_plan">
                      Send us a message for general questions about FutureStarr's custom package
                    </label>

                    <textarea id="custom_plan"
                              name="custom_plan"
                              rows="2"
                              class="form-control md-textarea"
                              placeholder="Describe your custom package request..."></textarea>

                    <span class="fs-help-text">
                      Purchase Commercial Ads for users to see on FutureStarr. Your ad will appear on the Talent Mall page.
                      <a href="javascript:void(0)" data-toggle="modal" data-target="#myModal-product">Contact Us</a>
                    </span>
                  </div>
                </div>
              </div>
            </div>

            <div class="update-btn">
              <a href="javascript:void(0)"
                 data-action="send-custom-plan"
                 data-role="seller"
                 class="fs-btn fs-btn--primary">
                Send
              </a>

              <a href="javascript:void(0)"
                 class="fs-btn fs-btn--ghost"
                 data-action="cancel-custom-plan">
                Cancel
              </a>
            </div>

          </div>
        </div>

      </div>
    </div>
  </section>

  {{-- Customer Service Modal --}}
  <div class="modal fade trophy-mod" id="myModal-product" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content buyer-form product customer-sec">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">×</button>
          <h4 class="modal-title">Customer Service</h4>
        </div>

        <div class="modal-body">
          <div class="form-group">
            <input type="text" class="form-control" placeholder="Name" name="name" id="name">
            <span class="invalid-feedback" id="nameError"></span>
          </div>

          <div class="form-group">
            <input type="email" class="form-control" placeholder="Email" name="email" id="seller_email">
            <span class="invalid-feedback" id="emailError"></span>
          </div>

          <div class="form-group">
            <textarea name="message" id="seller_message" placeholder="Message" required></textarea>
            <span class="invalid-feedback" id="messageError"></span>
          </div>
        </div>

        <div class="modal-footer sec-btn">
          <a href="javascript:void(0)"
             data-action="send-seller-contact"
             data-role="seller">
            Send
          </a>
          <a href="javascript:void(0)" data-dismiss="modal">Cancel</a>
        </div>
      </div>
    </div>
  </div>

  {{-- PayPal redirect modal (single shared) --}}
  <div id="paypalRedirectModal"
       class="modal fade"
       role="dialog"
       data-keyboard="false"
       data-backdrop="static"
       aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Redirecting...</h4>
        </div>
        <div class="modal-body">
          <p>Please wait while redirecting you to PayPal.</p>
        </div>
      </div>
    </div>
  </div>

  @include('frontend.talent.login')

  <a class="scroll-top-arrow" href="javascript:void(0);"><i class="ti-arrow-up"></i></a>
</div>
@endsection
