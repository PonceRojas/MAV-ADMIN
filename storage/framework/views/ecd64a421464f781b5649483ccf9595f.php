<?php
    $user = Auth::user();
    $role_has_permission = App\Models\Permission::where('role_id', $user->role_id)->pluck('permission')->toArray();

?>
<div class="sidebar-search">
    <input type="text" id="sideBarSearchInput" placeholder="<?php echo e(trans('lang.search_menu')); ?>" autocomplete="one-time-code"
        onkeyup="filterMenu()">
</div>
<nav class="sidebar-nav">

    <ul id="sidebarnav">

        <li>
            <a class="waves-effect waves-dark" href="<?php echo url('dashboard'); ?>" aria-expanded="false">

                <i class="mdi mdi-home"></i>

                <span class="hide-menu"><?php echo e(trans('lang.dashboard')); ?></span>

            </a>
        </li>
        <?php if(in_array('god-eye', $role_has_permission) || in_array('zone', $role_has_permission)): ?>
            <li class="nav-subtitle"><span class="nav-subtitle-span"><?php echo e(trans('lang.live_monitoring')); ?></span></li>
        <?php endif; ?>
        <?php if(in_array('god-eye', $role_has_permission)): ?>

            <li>
                <a class="waves-effect waves-dark" href="<?php echo url('map'); ?>" aria-expanded="false">

                    <i class="mdi mdi-home-map-marker"></i>

                    <span class="hide-menu"><?php echo e(trans('lang.gods_eye')); ?></span>

                </a>
            </li>
        <?php endif; ?>

        <?php if(in_array('zone', $role_has_permission)): ?>

            <li>
                <a class="waves-effect waves-dark" href="<?php echo url('zone'); ?>" aria-expanded="false">

                    <i class="mdi mdi-map-marker-circle"></i>

                    <span class="hide-menu"><?php echo e(trans('lang.zone')); ?></span>

                </a>
            </li>
        <?php endif; ?>

        <?php if(in_array('admins', $role_has_permission) || in_array('roles', $role_has_permission)): ?>
            <li class="nav-subtitle"><span class="nav-subtitle-span"><?php echo e(trans('lang.access_management')); ?></span></li>
            <li>
                <a class="has-arrow waves-effect waves-dark" href="#" aria-expanded="false">

                    <i class="mdi mdi-lock-outline"></i>

                    <span class="hide-menu"><?php echo e(trans('lang.access_control')); ?></span>

                </a>

                <ul aria-expanded="false" class="collapse">
                    <?php if(in_array('roles', $role_has_permission)): ?>
                        <li><a href="<?php echo url('role'); ?>"><?php echo e(trans('lang.role_plural')); ?></a></li>
                    <?php endif; ?>

                    <?php if(in_array('admins', $role_has_permission)): ?>
                        <li><a href="<?php echo url('admin-users'); ?>"><?php echo e(trans('lang.admin_plural')); ?></a></li>
                    <?php endif; ?>
                </ul>

            </li>

        <?php endif; ?>

        <?php if(in_array('users', $role_has_permission) || in_array('drivers', $role_has_permission)
            || in_array('documents', $role_has_permission) || in_array('deleted-documents', $role_has_permission) ||
            in_array('reports', $role_has_permission)): ?>


                <li class="nav-subtitle"><span class="nav-subtitle-span"><?php echo e(trans('lang.account_management')); ?></span></li>

        <?php endif; ?>

        <?php if(in_array('users', $role_has_permission)): ?>
            <li>
                <a class="waves-effect waves-dark user_menu" href="<?php echo url('users'); ?>" aria-expanded="false">

                    <i class="mdi mdi-account-multiple"></i>

                    <span class="hide-menu"><?php echo e(trans('lang.users')); ?></span>

                </a>
            </li>
        <?php endif; ?>

        <?php if(in_array('drivers', $role_has_permission) || in_array('approve_drivers', $role_has_permission) ||
            in_array('pending_drivers', $role_has_permission)): ?>
                <li>
                    <a class="has-arrow waves-effect waves-dark driver_menu" href="#" aria-expanded="false">

                        <i class="mdi mdi-account-card-details"></i>

                        <span class="hide-menu"><?php echo e(trans('lang.driver_plural')); ?></span>

                    </a>

                    <ul aria-expanded="false" class="collapse driver_sub_menu">
                        <?php if(in_array('drivers', $role_has_permission)): ?>
                            <li class="all_driver_menu"><a href="<?php echo url('drivers'); ?>"><?php echo e(trans('lang.all_drivers')); ?></a></li>
                        <?php endif; ?>
                        <?php if(in_array('approve_drivers', $role_has_permission)): ?>
                            <li class="approve_driver_menu"><a
                                    href="<?php echo url('drivers/approved'); ?>"><?php echo e(trans('lang.approved_drivers')); ?></a></li>
                        <?php endif; ?>
                        <?php if(in_array('pending_drivers', $role_has_permission)): ?>
                            <li class="pending_driver_menu"><a
                                    href="<?php echo url('drivers/pending'); ?>"><?php echo e(trans('lang.approval_pending_drivers')); ?></a></li>
                        <?php endif; ?>
                    </ul>

                </li>
        <?php endif; ?>

        <?php if(in_array('documents', $role_has_permission) || in_array('deleted-documents', $role_has_permission)): ?>

            <li>
                <a class="has-arrow waves-effect waves-dark document_menu" href="#" aria-expanded="false">

                    <i class="mdi mdi-file-document"></i>

                    <span class="hide-menu"><?php echo e(trans('lang.document_plural')); ?></span>

                </a>

                <ul aria-expanded="false" class="collapse document_sub_menu">

                    <?php if(in_array('documents', $role_has_permission)): ?>
                        <li class="all_document_menu">
                            <a href="<?php echo url('documents'); ?>"><?php echo e(trans('lang.all_document_plural')); ?></a>
                        </li>
                    <?php endif; ?>
                    <?php if(in_array('deleted-documents', $role_has_permission)): ?>
                        <li class="deleted_document_menu">
                            <a href="<?php echo url('documents/deleted'); ?>"><?php echo e(trans('lang.deleted_document_plural')); ?></a>
                        </li>
                    <?php endif; ?>
                </ul>

            </li>

        <?php endif; ?>

        <?php if(in_array('reports', $role_has_permission)): ?>
            <li>
                <a class="has-arrow waves-effect waves-dark report_menu" href="#" aria-expanded="false">
                    <i class="mdi mdi-calendar-check"></i>
                    <span class="hide-menu"><?php echo e(trans('lang.report_plural')); ?></span>
                </a>
                <ul aria-expanded="false" class="collapse report_sub_menu">
                    <li><a href="<?php echo url('reports/user'); ?>"><?php echo e(trans('lang.reports_user')); ?></a></li>
                    <li><a href="<?php echo url('reports/driver'); ?>"><?php echo e(trans('lang.reports_driver')); ?></a></li>
                    <li><a href="<?php echo url('reports/ride'); ?>"><?php echo e(trans('lang.reports_ride')); ?></a></li>
                    <li><a href="<?php echo url('reports/intercity'); ?>"><?php echo e(trans('lang.intercity_report')); ?></a></li>
                    <li><a href="<?php echo url('reports/transaction'); ?>"><?php echo e(trans('lang.reports_transaction')); ?></a></li>

                </ul>

            </li>
        <?php endif; ?>
        <?php if(in_array('subscription-plans', $role_has_permission) || in_array('subscription-history', $role_has_permission)): ?>

            <li class="nav-subtitle"><span class="nav-subtitle-span"><?php echo e(trans('lang.business_setup')); ?></span></li>
        <?php endif; ?>
        <li>
            <a class="has-arrow waves-effect waves-dark subscription_menu" href="#" aria-expanded="false">
                <i class="mdi mdi mdi-credit-card"></i>
                <span class="hide-menu"><?php echo e(trans('lang.subscription_plans')); ?></span>
            </a>
            <ul aria-expanded="false" class="collapse subscription_sub_menu">
                <?php if(in_array('subscription-plans', $role_has_permission)): ?>
                    <li class="subscription_plans_menu"><a
                            href="<?php echo url('subscription-plans'); ?>"><?php echo e(trans('lang.subscription_plans')); ?></a></li>
                <?php endif; ?>
                <?php if(in_array('subscription-history', $role_has_permission)): ?>
                    <li class="subscription_history_menu"><a
                            href="<?php echo route('driver.subscriptionHistory'); ?>"><?php echo e(trans('lang.subscription_history')); ?></a>
                    </li>
                <?php endif; ?>
            </ul>
        </li>
        <?php if(in_array('service', $role_has_permission) || in_array('ride_order', $role_has_permission)
            || in_array('intercity_service', $role_has_permission) || in_array('intercity_order', $role_has_permission)
            || in_array('freight', $role_has_permission)
            || in_array('airports', $role_has_permission)
            || in_array('vehicle-type', $role_has_permission)
            || in_array('driver-rules', $role_has_permission)
            || in_array('deleted-driver-rules', $role_has_permission)): ?>

                <li class="nav-subtitle"><span class="nav-subtitle-span"><?php echo e(trans('lang.ride_management')); ?></span></li>

        <?php endif; ?>

        <?php if(in_array('service', $role_has_permission) || in_array('ride_order', $role_has_permission)): ?>
            <li>
                <a class="has-arrow waves-effect waves-dark rides_menu" href="#" aria-expanded="false">
                    <i class="mdi mdi-map-marker-multiple"></i>
                    <span class="hide-menu"><?php echo e(trans('lang.order_plural')); ?></span>
                </a>
                <ul aria-expanded="false" class="collapse ride_sub_menu">
                    <?php if(in_array('service', $role_has_permission)): ?>
                        <li class="services_menu"><a href="<?php echo url('services'); ?>"><?php echo e(trans('lang.service_plural')); ?></a></li>
                    <?php endif; ?>
                    <?php if(in_array('ride_order', $role_has_permission)): ?>
                        <li class="rides_menu"><a href="<?php echo url('rides'); ?>"><?php echo e(trans('lang.ride_order_plural')); ?></a></li>
                    <?php endif; ?>
                </ul>
            </li>
        <?php endif; ?>
        <?php if(in_array('intercity_service', $role_has_permission) || in_array('intercity_order', $role_has_permission)): ?>

            <li>
                <a class="has-arrow waves-effect waves-dark intercity_service_menu" href="#" aria-expanded="false">
                    <i class="mdi mdi-city"></i>
                    <span class="hide-menu"><?php echo e(trans('lang.intercity')); ?></span>
                </a>
                <ul aria-expanded="false" class="collapse intercity_service_sub_menu">
                    <?php if(in_array('intercity_service', $role_has_permission)): ?>
                        <li class="intercity_service_menu"><a
                                href="<?php echo url('intercity-service'); ?>"><?php echo e(trans('lang.intercity_service_plural')); ?></a></li>
                    <?php endif; ?>
                    <?php if(in_array('intercity_order', $role_has_permission)): ?>
                        <li class="intercity_service_menu"><a
                                href="<?php echo url('intercity-service-rides'); ?>"><?php echo e(trans('lang.intercity_order_plural')); ?></a>
                        </li>
                    <?php endif; ?>
                </ul>
            </li>
        <?php endif; ?>
        <?php if(in_array('freight', $role_has_permission)): ?>
            <li>
                <a class="has-arrow waves-effect waves-dark freight_menu" href="#" aria-expanded="false">
                    <i class="mdi mdi-truck"></i>
                    <span class="hide-menu"><?php echo e(trans('lang.freight')); ?></span>
                </a>
                <ul aria-expanded="false" class="collapse freight_sub_menu">
                    <li class="freight_vehicle_menu"><a
                            href="<?php echo url('freight-vehicles'); ?>"><?php echo e(trans('lang.freight_vehicles')); ?></a></li>
                </ul>
            </li>
        <?php endif; ?>

        <?php if(in_array('airports', $role_has_permission)): ?>
            <li>
                <a class="waves-effect waves-dark airport_menu" href="<?php echo url('airports'); ?>" aria-expanded="false">
                    <i class="mdi mdi-airplane"></i>
                    <span class="hide-menu"><?php echo e(trans('lang.airports')); ?></span>
                </a>

            </li>
        <?php endif; ?>
        <?php if(in_array('vehicle-type', $role_has_permission)): ?>

            <li>
                <a class="waves-effect waves-dark vehicle_type_menu" href="<?php echo url('vehicle-type'); ?>"
                    aria-expanded="false">

                    <i class="mdi mdi-car"></i>

                    <span class="hide-menu"><?php echo e(trans('lang.vehicle_type')); ?></span>

                </a>
            </li>
        <?php endif; ?>
        <?php if(in_array('driver-rules', $role_has_permission) || in_array('deleted-driver-rules', $role_has_permission)): ?>

            <li>
                <a class="has-arrow waves-effect waves-dark driver_rules_menu" href="#" aria-expanded="false">
                    <i class="mdi mdi-playlist-check"></i>
                    <span class="hide-menu"><?php echo e(trans('lang.driver_rule_plural')); ?></span>
                </a>
                <ul aria-expanded="false" class="collapse driver_rules_sub_menu">
                    <?php if(in_array('driver-rules', $role_has_permission)): ?>
                        <li class="all_driver_rules_menu"><a
                                href="<?php echo url('driver-rules'); ?>"><?php echo e(trans('lang.all_driver_rule_plural')); ?></a></li>
                    <?php endif; ?>
                    <?php if(in_array('deleted-driver-rules', $role_has_permission)): ?>
                        <li class="deleted_driver_rules_menu"><a
                                href="<?php echo url('driver-rules/deleted'); ?>"><?php echo e(trans('lang.deleted_driver_rule_plural')); ?></a>
                        </li>
                    <?php endif; ?>
                </ul>
            </li>
        <?php endif; ?>

        <?php if(in_array('cms', $role_has_permission) || in_array('banners', $role_has_permission)
            || in_array('deleted-banner', $role_has_permission) || in_array('on-board', $role_has_permission)
            || in_array('faq', $role_has_permission)
            || in_array('sos', $role_has_permission)): ?>

                <li class="nav-subtitle"><span class="nav-subtitle-span"><?php echo e(trans('lang.app_management')); ?></span></li>
        <?php endif; ?>

        <?php if(in_array('cms', $role_has_permission)): ?>

            <li><a class="waves-effect waves-dark cms_page" href="<?php echo url('cms'); ?>" aria-expanded="false">
                    <i class="mdi mdi-book-open-page-variant"></i>
                    <span class="hide-menu"><?php echo e(trans('lang.cms_plural')); ?></span>
                </a>
            </li>
        <?php endif; ?>
        <?php if(in_array('banners', $role_has_permission) || in_array('deleted-banner', $role_has_permission)): ?>
            <li>
                <a class="has-arrow waves-effect waves-dark banner_menu" href="#" aria-expanded="false">
                    <i class="mdi mdi-monitor-multiple"></i>
                    <span class="hide-menu"><?php echo e(trans('lang.banner_plural')); ?></span>
                </a>
                <ul aria-expanded="false" class="collapse banner_sub_menu">
                    <?php if(in_array('banners', $role_has_permission)): ?>
                        <li class="all_banner_menu"><a href="<?php echo url('banners'); ?>"><?php echo e(trans('lang.all_banner_plural')); ?></a>
                        </li>
                    <?php endif; ?>
                    <?php if(in_array('deleted-banner', $role_has_permission)): ?>
                        <li class="deleted_banner_menu"><a
                                href="<?php echo url('banners/deleted'); ?>"><?php echo e(trans('lang.deleted_banner_plural')); ?></a></li>
                    <?php endif; ?>
                </ul>
            </li>
        <?php endif; ?>
        <?php if(in_array('on-board', $role_has_permission)): ?>
            <li><a class="waves-effect waves-dark onboard_menu" href="<?php echo url('on-board'); ?>" aria-expanded="false">
                    <i class="mdi mdi-book-open-page-variant"></i>
                    <span class="hide-menu"><?php echo e(trans('lang.on_board_plural')); ?></span>
                </a>
            </li>
        <?php endif; ?>
        <?php if(in_array('faq', $role_has_permission)): ?>

            <li><a class="waves-effect waves-dark faq_menu" href="<?php echo url('faq'); ?>" aria-expanded="false">
                    <i class="mdi mdi-comment-question-outline"></i>
                    <span class="hide-menu"><?php echo e(trans('lang.faq_plural')); ?></span>
                </a>
            </li>
        <?php endif; ?>
        <?php if(in_array('sos', $role_has_permission)): ?>
            <li><a class="waves-effect waves-dark sos_menu" href="<?php echo url('sos'); ?>" aria-expanded="false">
                    <i class="mdi mdi-heart-pulse"></i>
                    <span class="hide-menu"><?php echo e(trans('lang.sos')); ?></span>
                </a>
            </li>
        <?php endif; ?>

        <?php if(in_array('tax', $role_has_permission) || in_array('coupon', $role_has_permission)
            || in_array('deleted-coupon', $role_has_permission) || in_array('currency', $role_has_permission)
            || in_array('language', $role_has_permission) || in_array('deleted-language', $role_has_permission)
            || in_array('payout-request', $role_has_permission) ||
            in_array('drivers-wallet-transaction', $role_has_permission)
            || in_array('users-wallet-transaction', $role_has_permission) || in_array('global-setting', $role_has_permission)
            || in_array('admin-commission', $role_has_permission) || in_array('payment-method', $role_has_permission)
            || in_array('homepageTemplate', $role_has_permission) || in_array('header-template', $role_has_permission)
            || in_array('footer-template', $role_has_permission) || in_array('privacy', $role_has_permission)
            || in_array('terms', $role_has_permission)): ?>

                <li class="nav-subtitle"><span class="nav-subtitle-span"><?php echo e(trans('lang.setting_management')); ?></span></li>

        <?php endif; ?>
        <?php if(in_array('department-fares', $role_has_permission)): ?>
            <li>
                <a class="waves-effect waves-dark" href="<?php echo url('department-fares'); ?>" aria-expanded="false">
                    <i class="mdi mdi-cash-multiple"></i>
                    <span class="hide-menu"><?php echo e('Tarifas por departamento'); ?></span>
                </a>
            </li>
        <?php endif; ?>

        <?php if(in_array('tax', $role_has_permission)): ?>

            <li>
                <a class="waves-effect waves-dark tax_menu" href="<?php echo url('tax'); ?>" aria-expanded="false">

                    <i class="mdi mdi-cash"></i>

                    <span class="hide-menu"><?php echo e(trans('lang.tax_plural')); ?></span>

                </a>
            </li>

        <?php endif; ?>
        <?php if(in_array('coupon', $role_has_permission) || in_array('deleted-coupon', $role_has_permission)): ?>
            <li>
                <a class="has-arrow waves-effect waves-dark coupon_menu" href="#" aria-expanded="false">

                    <i class="mdi mdi-ticket-percent"></i>

                    <span class="hide-menu"><?php echo e(trans('lang.coupon_plural')); ?></span>

                </a>

                <ul aria-expanded="false" class="collapse coupon_sub_menu">
                    <?php if(in_array('coupon', $role_has_permission)): ?>
                        <li class="all_coupon_menu"><a href="<?php echo url('coupons'); ?>"><?php echo e(trans('lang.all_coupon_plural')); ?></a>
                        </li>
                    <?php endif; ?>
                    <?php if(in_array('deleted-coupon', $role_has_permission)): ?>
                        <li class="deleted_coupon_menu"><a
                                href="<?php echo url('coupons/deleted'); ?>"><?php echo e(trans('lang.deleted_coupon_plural')); ?></a></li>
                    <?php endif; ?>
                </ul>

            </li>
        <?php endif; ?>
        <?php if(in_array('currency', $role_has_permission)): ?>

            <li>
                <a class="waves-effect waves-dark currency" href="<?php echo url('currency'); ?>" aria-expanded="false">

                    <i class="mdi mdi-currency-usd"></i>

                    <span class="hide-menu"><?php echo e(trans('lang.currencies')); ?></span>

                </a>
            </li>
        <?php endif; ?>
        <?php if(in_array('language', $role_has_permission) || in_array('deleted-language', $role_has_permission)): ?>

            <li>
                <a class="has-arrow waves-effect waves-dark language_menu" href="#" aria-expanded="false">
                    <i class="mdi mdi-earth"></i>
                    <span class="hide-menu"><?php echo e(trans('lang.languages')); ?></span>
                </a>
                <ul aria-expanded="false" class="collapse language_sub_menu">
                    <?php if(in_array('language', $role_has_permission)): ?>

                        <li class="all_language_menu"><a
                                href="<?php echo url('settings/languages'); ?>"><?php echo e(trans('lang.all_languages')); ?></a></li>
                    <?php endif; ?>
                    <?php if(in_array('deleted-language', $role_has_permission)): ?>
                        <li class="deleted_language_menu"><a
                                href="<?php echo url('settings/languages/deleted'); ?>"><?php echo e(trans('lang.deleted_languages')); ?></a>
                        </li>
                    <?php endif; ?>
                </ul>
            </li>
        <?php endif; ?>

        <?php if(in_array('payout-request', $role_has_permission) ||
            in_array('drivers-wallet-transaction', $role_has_permission) ||
            in_array('users-wallet-transaction', $role_has_permission)): ?>

                <li>
                    <a class="has-arrow waves-effect waves-dark" href="#" aria-expanded="false">
                        <i class="mdi mdi-bank"></i>
                        <span class="hide-menu"><?php echo e(trans('lang.payment_plural')); ?></span>
                    </a>
                    <?php if(in_array('payout-request', $role_has_permission)): ?>
                        <ul aria-expanded="false" class="collapse">
                            <li><a href="<?php echo url('payoutRequest'); ?>"><?php echo e(trans('lang.payout_request')); ?></a></li>
                        </ul>
                    <?php endif; ?>
                    <?php if(in_array('drivers-wallet-transaction', $role_has_permission)): ?>
                        <ul aria-expanded="false" class="collapse">
                            <li><a href="<?php echo url('walletTransaction/driver'); ?>"><?php echo e(trans('lang.drivers_wallet_transactions')); ?></a>
                            </li>
                        </ul>
                    <?php endif; ?>
                    <?php if(in_array('users-wallet-transaction', $role_has_permission)): ?>
                        <ul aria-expanded="false" class="collapse">
                            <li><a href="<?php echo url('walletTransaction/user'); ?>"><?php echo e(trans('lang.users_wallet_transactions')); ?></a></li>
                        </ul>
                    <?php endif; ?>
                </li>
        <?php endif; ?>
        <?php if(in_array('global-setting', $role_has_permission) || in_array('admin-commission', $role_has_permission) ||
            in_array('payment-method', $role_has_permission)
            || in_array('homepageTemplate', $role_has_permission) || in_array('header-template', $role_has_permission) ||
            in_array('footer-template', $role_has_permission)
            || in_array('privacy', $role_has_permission) || in_array('terms', $role_has_permission) || in_array('schedule-notification', $role_has_permission)): ?>

                <li>
                    <a class="has-arrow waves-effect waves-dark setting_menu" href="#" aria-expanded="false">

                        <i class="mdi mdi-settings"></i>

                        <span class="hide-menu"><?php echo e(trans('lang.app_setting')); ?></span>

                    </a>

                    <ul aria-expanded="false" class="collapse setting_sub_menu">
                        <?php if(in_array('global-setting', $role_has_permission)): ?>
                            <li><a href="<?php echo url('settings/globals'); ?>"><?php echo e(trans('lang.app_setting_globals')); ?></a></li>
                        <?php endif; ?>
                        <?php if(in_array('admin-commission', $role_has_permission)): ?>
                            <li><a href="<?php echo url('settings/businessModel'); ?>"><?php echo e(trans('lang.business_model_settings')); ?></a></li>
                        <?php endif; ?>
                        <?php if(in_array('schedule-notification', $role_has_permission)): ?>
                            <li><a
                                    href="<?php echo url('settings/scheduleNotification'); ?>"><?php echo e(trans('lang.schedule_notification_setting')); ?></a>
                            </li>
                        <?php endif; ?>
                        <?php if(in_array('payment-method', $role_has_permission)): ?>

                            <li><a href="<?php echo url('settings/payments/stripe'); ?>"
                                    class="setting_payment_menu"><?php echo e(trans('lang.payment_methods')); ?></a></li>
                        <?php endif; ?>
                        <?php if(in_array('homepageTemplate', $role_has_permission)): ?>

                            <li><a href="<?php echo url('settings/landingPageTemplate'); ?>"><?php echo e(trans('lang.homepageTemplate')); ?></a></li>
                        <?php endif; ?>
                        <?php if(in_array('header-template', $role_has_permission)): ?>

                            <li><a href="<?php echo url('settings/headerTemplate'); ?>"><?php echo e(trans('lang.header_template')); ?></a></li>
                        <?php endif; ?>
                        <?php if(in_array('footer-template', $role_has_permission)): ?>

                            <li><a href="<?php echo url('settings/footerTemplate'); ?>"><?php echo e(trans('lang.footer_template')); ?></a></li>
                        <?php endif; ?>
                        <?php if(in_array('privacy', $role_has_permission)): ?>

                            <li><a href="<?php echo url('settings/privacyPolicy'); ?>"><?php echo e(trans('lang.privacy_policy')); ?></a></li>
                        <?php endif; ?>
                        <?php if(in_array('terms', $role_has_permission)): ?>

                            <li><a href="<?php echo url('settings/termsAndConditions'); ?>"><?php echo e(trans('lang.terms_and_conditions')); ?></a></li>
                        <?php endif; ?>
                    </ul>

                </li>
        <?php endif; ?>


    </ul>

    <p class="web_version"></p>

</nav>
<script>
    function filterMenu() {
        const searchInput=document.getElementById('sideBarSearchInput').value.toLowerCase();
        const menuItems=document.getElementById('sidebarnav').getElementsByTagName('li');
        for(let i=0;i<menuItems.length;i++) {
            const item=menuItems[i];
            const itemText=item.textContent.toLowerCase();
            if(itemText.indexOf(searchInput)===-1) {
                item.style.display='none';
            } else {
                item.style.display='';
            }
        }
    }
</script><?php /**PATH C:\Users\Mike\Documents\Mujeres Al Volante\MAV-ADMIN\resources\views/layouts/menu.blade.php ENDPATH**/ ?>