<?php

namespace Sunnysideup\Bookings\Forms;

use SilverStripe\Control\HTTPRequest;
use SilverStripe\Core\Convert;
use SilverStripe\Core\Injector\Injector;
use SilverStripe\Forms\CheckboxField;
use SilverStripe\Forms\EmailField;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\Form;
use SilverStripe\Forms\FormAction;
use SilverStripe\Forms\HiddenField;

/**
  * ### @@@@ START REPLACEMENT @@@@ ###
  * WHY: automated upgrade
  * OLD: SilverStripe\Forms\RequiredFields
  * NEW: SilverStripe\Forms\RequiredFieldsValidator ...  (COMPLEX)
  * EXP: Removed deprecated class SilverStripe\Forms\RequiredFields - renamed to RequiredFieldsValidator. See: https://docs.silverstripe.org/en/6/changelogs/6.0.0/
  * ### @@@@ STOP REPLACEMENT @@@@ ###
  */
use SilverStripe\Forms\RequiredFieldsValidator;
use Sunnysideup\Bookings\Model\Booking;
use Sunnysideup\Bookings\Model\TourBookingSettings;

class TourBookingCancellationForm extends Form
{
    public function __construct($controller, $name, $bookingCode)
    {
        $fieldList = FieldList::create();

        $fieldList->push(
            CheckboxField::create('ConfirmCancellation', 'Confirm Cancellation')
        );

        $fieldList->push(
            EmailField::create('ConfirmingEmail', 'Confirm your email')
        );

        $fieldList->push(
            HiddenField::create('BookingCode', 'BookingCode', $bookingCode)
        );

        $actions = FieldList::create(
            FormAction::create(
                'cancelbooking',
                'Cancel Booking'
            )
        );

        $validator = new RequiredFields(['BookingCode', 'ConfirmCancellation', 'ConfirmingEmail']);

        parent::__construct($controller, $name, $fieldList, $actions, $validator);

        return $this;
    }

    /**
     * Form action handler for TourBookingCancellationForm.
     *
     * @param array $data The form request data submitted
     * @param Form  $form The {@link Form} this was submitted on
     */
    public function cancelbooking(array $data, Form $form, HTTPRequest $request)
    {
        $data = Convert::raw2sql($data);
        $booking = Booking::get()->filter(['Code' => $data['BookingCode']])->first();
        if (null !== $booking) {
            if ($data['ConfirmingEmail'] === $booking->InitiatingEmail) {
                //do nothing
            } else {
                $settings = TourBookingSettings::inst();
                $email = $settings->Administrator()->Email;
                $this->sessionError(
                    'You need to enter the same email address used to create the original booking, please try again or contact the tour manager for assistance: ' . $email,
                    'bad'
                );

                return $this->controller->redirectBack();
            }
            $booking->Cancelled = true;
            $booking->write();

            $settings = TourBookingSettings::inst();

            $confirmationEmail = $settings->CancellationConfirmationEmail();
            $confirmationEmail->sendOne($booking);

            return $this->controller->redirectBack();
        }
    }
}
