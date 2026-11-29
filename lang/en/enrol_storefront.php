<?php
// This file is part of Moodle - https://moodle.org/
/**
 * File documentation for lang/en/enrol_storefront.php.
 *
 * @package   enrol_storefront
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license   108design source-available software license; see LICENSE.md
 */
// This file is part of a 108design source-available software product.
// Copyright (C) 2026 Andreas Giesen <andreas@108design.com>

$string['pluginname'] = 'Storefront Enrolment';
$string['licensepolicyproduct'] = 'Storefront Enrolment';
$string['pluginname_desc'] = 'Link Storefront products to Moodle courses and grant access after Storefront verifies payment.';
$string['hostunsupported'] = 'Install or upgrade 108design Storefront to a compatible version before continuing.';
$string['storefront:config'] = 'Configure Storefront course purchase enrolment';
$string['storefront:manage'] = 'Manage Storefront course purchase enrolments';
$string['storefront:unenrol'] = 'Unenrol Storefront course customers';
$string['product'] = 'Storefront product';
$string['product_help'] = 'Links this course to a Storefront licence, software or course product. One product may include multiple courses and one course may belong to multiple products.';
$string['productmissing'] = 'Select an available Storefront product.';
$string['productmapped'] = 'This product is already linked to this course.';
$string['instanceexists'] = 'This course already has a Storefront purchase enrolment method.';
$string['restorehint'] = 'Restored inactive Storefront hint: {$a}';
$string['purchasenote'] = 'This method grants course access once Storefront verifies payment and links the order to the customer\'s Moodle account.';
$string['instancename'] = 'Custom instance name';
$string['instancename_help'] = 'Use a name that distinguishes this mapping from other enrolment methods in the course.';
$string['instancestatus'] = 'Status';
$string['instancestatus_help'] = 'Enable this mapping to deliver course access for the selected Storefront product.';
$string['instancerole'] = 'Role';
$string['instancerole_help'] = 'The plugin assigns this Moodle role in the course when it delivers access.';
$string['gotostore'] = 'View in store';
$string['courselink'] = '{$a->product} · {$a->course}';
$string['mappingunavailable'] = 'This Storefront product is not linked to an available course enrolment method.';
$string['subscriptionexpiryinvalid'] = 'The verified subscription period does not grant current course access.';
$string['privacy:metadata:enrol_storefront_purchase'] = 'Stores the relationship between a verified Storefront order and course access.';
$string['privacy:metadata:enrol_storefront_purchase:userid'] = 'The customer who received course access.';
$string['privacy:metadata:enrol_storefront_purchase:orderid'] = 'The Storefront order that granted access.';
$string['privacy:metadata:enrol_storefront_purchase:orderlineid'] = 'The immutable Storefront order line fulfilled by this access record.';
$string['privacy:metadata:enrol_storefront_purchase:courseid'] = 'The course made accessible.';
$string['privacy:metadata:enrol_storefront_purchase:status'] = 'The current delivery status.';
$string['privacy:metadata:enrol_storefront_purchase:manualsuspended'] = 'Whether a shop operator has suspended this purchased course access.';
$string['eventmanualaccesschanged'] = 'Manual course access changed';
$string['privacy:metadata:enrol_storefront_purchase:timestart'] = 'When access began.';
$string['privacy:metadata:enrol_storefront_purchase:timeend'] = 'When access ends, or zero for unlimited access.';
$string['privacy:metadata:enrol_storefront_purchase:timecreated'] = 'When the delivery record was created.';
$string['privacy:metadata:enrol_storefront_purchase:timemodified'] = 'When the delivery record was last changed.';
$string['licensepolicydegradation'] = 'Course fulfilment is included in Storefront and has no separate licence gate. Normal dependency preflight remains in place.';
$string['enrolperiod'] = 'Course access duration';
$string['enrolperiod_help'] = 'Leave disabled for access without a scheduled end date. A timed period starts when course access is delivered. Changes apply to future orders; saved orders retain their original duration.';
$string['unlimitedaccess'] = 'No fixed end date';
$string['gateway_buy'] = 'Buy course access';
$string['gateway_oneoff'] = 'One-time payment. Access starts when provisioned; the duration is shown per course.';
$string['gateway_subscription'] = 'Subscription. Check the billing interval and terms at checkout.';
$string['gateway_return'] = 'Continue to your course';
$string['updateinfo_heading'] = 'Package information: {$a}';
$string['updateinfo_verified'] = 'The embedded publisher record matches the installed release line.';
$string['updateinfo_missing'] = 'This package has no embedded publisher verification record.';
$string['updateinfo_line'] = 'This package identifies a different release line from the installed plugin.';
$string['updateinfo_mismatch'] = 'The embedded publisher record could not be verified against the installed plugin\'s publisher information.';
$string['updateinfo_unavailable'] = 'Publisher information for the selected package could not be read.';
$string['updateinfo_choice'] = 'Review the package source and Moodle\'s validation details before continuing. Use "{$a}" below to cancel.';
