<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Purchase
 *
 * @ORM\Table(name="purchase", indexes={@ORM\Index(name="job_idJob", columns={"job_idJob"})})
 * @ORM\Entity
 */
class Purchase
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idPurchase", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $idpurchase;

    /**
     * @var string
     *
     * @ORM\Column(name="orderNumber", type="string", length=255, nullable=true)
     */
    private $ordernumber;

    /**
     * @var string
     *
     * @ORM\Column(name="elementNumber", type="string", length=255, nullable=true)
     */
    private $elementnumber;

    /**
     * @var string
     *
     * @ORM\Column(name="quantity", type="string", length=45, nullable=true)
     */
    private $quantity;

    /**
     * @var string
     *
     * @ORM\Column(name="purchaseName", type="string", length=45, nullable=true)
     */
    private $purchasename;

    /**
     * @var string
     *
     * @ORM\Column(name="purchaseDescription", type="string", length=45, nullable=true)
     */
    private $purchasedescription;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="sendDate", type="datetime", nullable=true)
     */
    private $senddate;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="returnDate", type="datetime", nullable=true)
     */
    private $returndate;

    /**
     * @var \Admin\Entity\Job
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\Job")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="job_idJob", referencedColumnName="idJob")
     * })
     */
    private $jobjob;



    /**
     * Get idpurchase
     *
     * @return integer
     */
    public function getIdpurchase()
    {
        return $this->idpurchase;
    }

    /**
     * Set ordernumber
     *
     * @param string $ordernumber
     *
     * @return Purchase
     */
    public function setOrdernumber($ordernumber)
    {
        $this->ordernumber = $ordernumber;

        return $this;
    }

    /**
     * Get ordernumber
     *
     * @return string
     */
    public function getOrdernumber()
    {
        return $this->ordernumber;
    }

    /**
     * Set elementnumber
     *
     * @param string $elementnumber
     *
     * @return Purchase
     */
    public function setElementnumber($elementnumber)
    {
        $this->elementnumber = $elementnumber;

        return $this;
    }

    /**
     * Get elementnumber
     *
     * @return string
     */
    public function getElementnumber()
    {
        return $this->elementnumber;
    }

    /**
     * Set quantity
     *
     * @param string $quantity
     *
     * @return Purchase
     */
    public function setQuantity($quantity)
    {
        $this->quantity = $quantity;

        return $this;
    }

    /**
     * Get quantity
     *
     * @return string
     */
    public function getQuantity()
    {
        return $this->quantity;
    }

    /**
     * Set purchasename
     *
     * @param string $purchasename
     *
     * @return Purchase
     */
    public function setPurchasename($purchasename)
    {
        $this->purchasename = $purchasename;

        return $this;
    }

    /**
     * Get purchasename
     *
     * @return string
     */
    public function getPurchasename()
    {
        return $this->purchasename;
    }

    /**
     * Set purchasedescription
     *
     * @param string $purchasedescription
     *
     * @return Purchase
     */
    public function setPurchasedescription($purchasedescription)
    {
        $this->purchasedescription = $purchasedescription;

        return $this;
    }

    /**
     * Get purchasedescription
     *
     * @return string
     */
    public function getPurchasedescription()
    {
        return $this->purchasedescription;
    }

    /**
     * Set senddate
     *
     * @param \DateTime $senddate
     *
     * @return Purchase
     */
    public function setSenddate($senddate)
    {
        $this->senddate = $senddate;

        return $this;
    }

    /**
     * Get senddate
     *
     * @return \DateTime
     */
    public function getSenddate()
    {
        return $this->senddate;
    }

    /**
     * Set returndate
     *
     * @param \DateTime $returndate
     *
     * @return Purchase
     */
    public function setReturndate($returndate)
    {
        $this->returndate = $returndate;

        return $this;
    }

    /**
     * Get returndate
     *
     * @return \DateTime
     */
    public function getReturndate()
    {
        return $this->returndate;
    }

    /**
     * Set jobjob
     *
     * @param \Admin\Entity\Job $jobjob
     *
     * @return Purchase
     */
    public function setJobjob(\Admin\Entity\Job $jobjob = null)
    {
        $this->jobjob = $jobjob;

        return $this;
    }

    /**
     * Get jobjob
     *
     * @return \Admin\Entity\Job
     */
    public function getJobjob()
    {
        return $this->jobjob;
    }
}
