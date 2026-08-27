<?php
declare(strict_types=1);

namespace AadeoVibes\App\Services;

/**
 * Service for handling external notifications (Email, WhatsApp)
 */
class NotificationService
{
    /**
     * Stub for sending an order confirmation email
     * 
     * @param string $email
     * @param array $orderData
     * @return bool
     */
    public static function sendOrderConfirmationEmail(string $email, array $orderData): bool
    {
        // TODO: Implement actual SMTP logic using PHPMailer or Symphony Mailer
        // For now, this is a stub simulating a successful send.
        
        $subject = "Order Confirmation - #" . str_pad((string)$orderData['id'], 6, '0', STR_PAD_LEFT);
        $message = "Thank you for your order! Total: ₹" . number_format((float)$orderData['total_amount'], 2);
        
        // Return true to simulate success
        return true;
    }

    /**
     * Stub for sending a WhatsApp notification
     * 
     * @param string $phone
     * @param string $message
     * @return bool
     */
    public static function sendWhatsAppAlert(string $phone, string $message): bool
    {
        // TODO: Implement actual Twilio or Meta WhatsApp Business API integration
        // Return true to simulate success
        return true;
    }
}
