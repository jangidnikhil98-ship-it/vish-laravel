<?php

namespace App\Services;

use App\Models\XeroToken;
use XeroAPI\XeroPHP\Api\AccountingApi;
use XeroAPI\XeroPHP\ApiException;
use XeroAPI\XeroPHP\Configuration;

class XeroService
{
    private $apiInstance;
    private $xeroData;

    public function __construct()
    {
        $this->initializeApiInstance();
    }

    /**
     * Initialize the API instance with the current access token.
     */
    private function initializeApiInstance()
    {
        $this->xeroData = XeroToken::first();
        $config = Configuration::getDefaultConfiguration()->setAccessToken($this->xeroData->access_token);
        $this->apiInstance = new AccountingApi(null, $config);
    }

    /**
     * Handle token refresh and retry the request if a 401 error occurs.
     */
    private function handleApiRequest(callable $apiCall)
    {
        try {
            return $apiCall();
        } catch (ApiException $e) {
            if ($e->getCode() === 401) {
                $this->refreshToken();
                return $apiCall();
            }

            throw new \Exception('API request failed: ' . $e->getMessage());
        }
    }

    /**
     * Refresh the access token and reinitialize the API instance.
     */
    public function refreshToken()
    {
        if (!$this->xeroData || !$this->xeroData->refresh_token) {
            throw new \Exception('Refresh token not found. Please reauthenticate.');
        }

        $provider = new \League\OAuth2\Client\Provider\GenericProvider([
            'clientId'                => config('xero.api_keys.clientId'),
            'clientSecret'            => config('xero.api_keys.clientSecret'),
            'redirectUri'             => config('xero.api_keys.redirectUri'),
            'urlAuthorize'            => '',
            'urlAccessToken'          => 'https://identity.xero.com/connect/token',
            'urlResourceOwnerDetails' => '',
        ]);

        try {
            $newToken = $provider->getAccessToken('refresh_token', [
                'refresh_token' => $this->xeroData->refresh_token,
            ]);

            $this->xeroData->update([
                'access_token'  => $newToken->getToken(),
                'refresh_token' => $newToken->getRefreshToken(),
                'expires_at'    => date('Y-m-d H:i:s', $newToken->getExpires()),
            ]);

            // Reinitialize the API instance with the new token
            $this->initializeApiInstance();

            return $newToken->getToken();
        } catch (\Exception $e) {
            throw new \Exception('Error refreshing token: ' . $e->getMessage());
        }
    }

    /**
     * Get invoices from Xero.
     */
    public function getInvoices()
    {
        return $this->handleApiRequest(function () {
            $invoices = $this->apiInstance->getInvoices($this->xeroData->tenant_id);
            return $invoices->getInvoices();
        });
    }

    /**
     * Create an invoice in Xero.
     */
    public function createInvoice($invoiceData)
    {
        return $this->handleApiRequest(function () use ($invoiceData) {
            return $this->apiInstance->createInvoices($this->xeroData->tenant_id, $invoiceData);
        });
    }

    /**
     * Create a contact in Xero.
     */
    public function createContact($contactData)
    {
        return $this->handleApiRequest(function () use ($contactData) {
            return $this->apiInstance->createContacts($this->xeroData->tenant_id, $contactData);
        });
    }

    /**
     * Get purchase orders from Xero.
     */
    public function getPurchaseOrders()
    {
        return $this->handleApiRequest(function () {
            $purchaseOrders = $this->apiInstance->getPurchaseOrders($this->xeroData->tenant_id);
            return $purchaseOrders->getPurchaseOrders();
        });
    }

    /**
     * Create a purchase order in Xero.
     */
    public function createPurchaseOrder($purchaseOrderData)
    {
        return $this->handleApiRequest(function () use ($purchaseOrderData) {
            return $this->apiInstance->createPurchaseOrders($this->xeroData->tenant_id, $purchaseOrderData);
        });
    }

    /**
     * Download a purchase order as a PDF.
     */
    public function downloadPurchaseOrderPdf($purchaseOrderNumber)
    {
        return $this->handleApiRequest(function () use ($purchaseOrderNumber) {
            return $this->apiInstance->getPurchaseOrderAsPdf($this->xeroData->tenant_id, $purchaseOrderNumber);
        });
    }

    /**
     * Download an invoice as a PDF.
     */
    public function downloadInvoicePdf($invoiceNumber)
    {
        return $this->handleApiRequest(function () use ($invoiceNumber) {
            return $this->apiInstance->getInvoiceAsPdf($this->xeroData->tenant_id, $invoiceNumber);
        });
    }
}
