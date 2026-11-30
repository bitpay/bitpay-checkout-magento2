<?php
declare(strict_types=1);

namespace Bitpay\BPCheckout\Model;

use Bitpay\BPCheckout\Model\ResourceModel\BitpayInvoice;

class BitpayInvoiceRepository
{
    private BitpayInvoice $bitpayInvoice;

    public function __construct(BitpayInvoice $bitpayInvoice)
    {
        $this->bitpayInvoice = $bitpayInvoice;
    }

    /**
     * Add BitPay Invoice data
     *
     * @param string $orderId
     * @param string $invoiceID
     * @param int $expirationTime
     * @param int|null $acceptanceWindow
     * @param string|null $bitpayToken
     * @return void
     */
    public function add(
        string $orderId,
        string $invoiceID,
        int $expirationTime,
        ?int $acceptanceWindow,
        ?string $bitpayToken
    ): void {
        $this->bitpayInvoice->add($orderId, $invoiceID, $expirationTime, $acceptanceWindow, $bitpayToken);
    }

    /**
     * Get Invoice by order id
     *
     * @param string $orderId
     * @return array|null
     */
    public function getByOrderId(string $orderId): ?array
    {
        return $this->bitpayInvoice->getByOrderId($orderId);
    }

    /**
     * Get Invoice by order entity id and BitPay invoice id
     *
     * @param string $orderId Order entity id
     * @param string $invoiceId BitPay invoice id
     * @return array|null
     */
    public function getByOrderIdAndInvoiceId(string $orderId, string $invoiceId): ?array
    {
        return $this->bitpayInvoice->getByOrderIdAndInvoiceId($orderId, $invoiceId);
    }
}
