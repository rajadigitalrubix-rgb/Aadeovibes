<?php
declare(strict_types=1);

namespace AadeoVibes\App\Controllers\Customer;

use AadeoVibes\App\Core\BaseController;
use AadeoVibes\App\Middleware\AuthMiddleware;

/**
 * AddressController
 * Handles customer delivery address CRUD operations.
 */
class AddressController extends BaseController
{
    public function __construct()
    {
        parent::__construct();
        AuthMiddleware::requireLogin();
    }

    public function index(): void
    {
        $userId = $_SESSION['user_id'];
        
        $addresses = $this->db->fetchAll(
            "SELECT * FROM addresses WHERE user_id = ? ORDER BY is_default DESC, created_at DESC",
            [$userId]
        );

        $pageTitle = 'My Addresses';
        $flash = $this->getFlash();

        $this->render('customer/account/addresses', compact('pageTitle', 'addresses', 'flash'));
    }

    public function create(): void
    {
        $pageTitle = 'Add New Address';
        $flash = $this->getFlash();
        $address = null;

        $this->render('customer/account/address_form', compact('pageTitle', 'flash', 'address'));
    }

    public function store(): void
    {
        $this->validateCsrf();
        $userId = $_SESSION['user_id'];

        $firstName = trim($_POST['first_name'] ?? '');
        $lastName = trim($_POST['last_name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $addressLine1 = trim($_POST['address_line1'] ?? '');
        $addressLine2 = trim($_POST['address_line2'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $state = trim($_POST['state'] ?? '');
        $postalCode = trim($_POST['postal_code'] ?? '');
        $country = trim($_POST['country'] ?? 'India');
        $isDefault = isset($_POST['is_default']) ? 1 : 0;

        if (empty($firstName) || empty($lastName) || empty($phone) || empty($addressLine1) || empty($city) || empty($state) || empty($postalCode)) {
            $this->flash('error', 'Please fill in all required fields.');
            $this->redirect('/account/addresses/add');
        }

        try {
            if ($isDefault) {
                // Remove default from all other addresses
                $this->db->execute("UPDATE addresses SET is_default = 0 WHERE user_id = ?", [$userId]);
            } else {
                // If this is the first address, make it default automatically
                $count = $this->db->fetchOne("SELECT COUNT(*) as count FROM addresses WHERE user_id = ?", [$userId])['count'];
                if ($count == 0) {
                    $isDefault = 1;
                }
            }

            $this->db->execute(
                "INSERT INTO addresses (user_id, first_name, last_name, phone, address_line1, address_line2, city, state, postal_code, country, is_default)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
                [$userId, $firstName, $lastName, $phone, $addressLine1, $addressLine2, $city, $state, $postalCode, $country, $isDefault]
            );

            $this->flash('success', 'Address added successfully.');
            $this->redirect('/account/addresses');
        } catch (\Exception $e) {
            $this->flash('error', 'Error saving address. Please try again.');
            $this->redirect('/account/addresses/add');
        }
    }

    public function edit(int $id): void
    {
        $userId = $_SESSION['user_id'];
        
        $address = $this->db->fetchOne(
            "SELECT * FROM addresses WHERE id = ? AND user_id = ?",
            [$id, $userId]
        );

        if (!$address) {
            $this->flash('error', 'Address not found.');
            $this->redirect('/account/addresses');
        }

        $pageTitle = 'Edit Address';
        $flash = $this->getFlash();

        $this->render('customer/account/address_form', compact('pageTitle', 'flash', 'address'));
    }

    public function update(int $id): void
    {
        $this->validateCsrf();
        $userId = $_SESSION['user_id'];

        $firstName = trim($_POST['first_name'] ?? '');
        $lastName = trim($_POST['last_name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $addressLine1 = trim($_POST['address_line1'] ?? '');
        $addressLine2 = trim($_POST['address_line2'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $state = trim($_POST['state'] ?? '');
        $postalCode = trim($_POST['postal_code'] ?? '');
        $country = trim($_POST['country'] ?? 'India');
        $isDefault = isset($_POST['is_default']) ? 1 : 0;

        if (empty($firstName) || empty($lastName) || empty($phone) || empty($addressLine1) || empty($city) || empty($state) || empty($postalCode)) {
            $this->flash('error', 'Please fill in all required fields.');
            $this->redirect("/account/addresses/edit/{$id}");
        }

        try {
            // Verify ownership
            $address = $this->db->fetchOne("SELECT id FROM addresses WHERE id = ? AND user_id = ?", [$id, $userId]);
            if (!$address) {
                $this->flash('error', 'Address not found.');
                $this->redirect('/account/addresses');
            }

            if ($isDefault) {
                $this->db->execute("UPDATE addresses SET is_default = 0 WHERE user_id = ?", [$userId]);
            }

            $this->db->execute(
                "UPDATE addresses 
                 SET first_name = ?, last_name = ?, phone = ?, address_line1 = ?, address_line2 = ?, 
                     city = ?, state = ?, postal_code = ?, country = ?, is_default = ?, updated_at = NOW()
                 WHERE id = ? AND user_id = ?",
                [$firstName, $lastName, $phone, $addressLine1, $addressLine2, $city, $state, $postalCode, $country, $isDefault, $id, $userId]
            );

            $this->flash('success', 'Address updated successfully.');
            $this->redirect('/account/addresses');
        } catch (\Exception $e) {
            $this->flash('error', 'Error updating address. Please try again.');
            $this->redirect("/account/addresses/edit/{$id}");
        }
    }

    public function destroy(int $id): void
    {
        $this->validateCsrf();
        $userId = $_SESSION['user_id'];

        try {
            // Get the address to check if it was default
            $address = $this->db->fetchOne("SELECT is_default FROM addresses WHERE id = ? AND user_id = ?", [$id, $userId]);
            
            if ($address) {
                $this->db->execute("DELETE FROM addresses WHERE id = ? AND user_id = ?", [$id, $userId]);
                
                // If it was default, make the most recent remaining address the default
                if ($address['is_default']) {
                    $this->db->execute("UPDATE addresses SET is_default = 1 WHERE user_id = ? ORDER BY created_at DESC LIMIT 1", [$userId]);
                }
                
                $this->flash('success', 'Address deleted successfully.');
            } else {
                $this->flash('error', 'Address not found.');
            }
        } catch (\Exception $e) {
            $this->flash('error', 'Error deleting address.');
        }

        $this->redirect('/account/addresses');
    }

    public function makeDefault(int $id): void
    {
        $this->validateCsrf();
        $userId = $_SESSION['user_id'];

        try {
            $this->db->execute("UPDATE addresses SET is_default = 0 WHERE user_id = ?", [$userId]);
            $this->db->execute("UPDATE addresses SET is_default = 1 WHERE id = ? AND user_id = ?", [$id, $userId]);
            $this->flash('success', 'Default address updated.');
        } catch (\Exception $e) {
            $this->flash('error', 'Error updating default address.');
        }

        $this->redirect('/account/addresses');
    }
}
