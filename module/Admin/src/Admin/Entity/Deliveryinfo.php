<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Deliveryinfo
 *
 * @ORM\Table(name="deliveryinfo", indexes={@ORM\Index(name="job_idJob", columns={"job_idJob"}), @ORM\Index(name="deliverer_idDeliverer", columns={"deliverer_idDeliverer"})})
 * @ORM\Entity
 */
class Deliveryinfo
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idDeliveryInfo", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $iddeliveryinfo;

    /**
     * @var string
     *
     * @ORM\Column(name="nameDeliveryInfo", type="string", length=255, nullable=true)
     */
    private $namedeliveryinfo;

    /**
     * @var string
     *
     * @ORM\Column(name="nameDeliveryInfo_2", type="string", length=255, nullable=true)
     */
    private $namedeliveryinfo2;

    /**
     * @var string
     *
     * @ORM\Column(name="address", type="string", length=255, nullable=true)
     */
    private $address;

    /**
     * @var string
     *
     * @ORM\Column(name="address_2", type="string", length=255, nullable=true)
     */
    private $address2;

    /**
     * @var string
     *
     * @ORM\Column(name="zipCode", type="string", length=45, nullable=true)
     */
    private $zipcode;

    /**
     * @var string
     *
     * @ORM\Column(name="city", type="string", length=255, nullable=true)
     */
    private $city;

    /**
     * @var string
     *
     * @ORM\Column(name="country", type="string", length=255, nullable=true)
     */
    private $country;

    /**
     * @var string
     *
     * @ORM\Column(name="contact", type="string", length=255, nullable=true)
     */
    private $contact;

    /**
     * @var string
     *
     * @ORM\Column(name="tel", type="string", length=255, nullable=true)
     */
    private $tel;

    /**
     * @var string
     *
     * @ORM\Column(name="expectedQuantity", type="string", length=255, nullable=true)
     */
    private $expectedquantity;

    /**
     * @var string
     *
     * @ORM\Column(name="comments", type="string", length=255, nullable=false)
     */
    private $comments;

    /**
     * @var integer
     *
     * @ORM\Column(name="deliverySeq", type="integer", nullable=false)
     */
    private $deliveryseq;

    /**
     * @var \Admin\Entity\Deliverer
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\Deliverer")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="deliverer_idDeliverer", referencedColumnName="idDeliverer")
     * })
     */
    private $delivererdeliverer;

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
     * Get iddeliveryinfo
     *
     * @return integer
     */
    public function getIddeliveryinfo()
    {
        return $this->iddeliveryinfo;
    }

    /**
     * Set namedeliveryinfo
     *
     * @param string $namedeliveryinfo
     *
     * @return Deliveryinfo
     */
    public function setNamedeliveryinfo($namedeliveryinfo)
    {
        $this->namedeliveryinfo = $namedeliveryinfo;

        return $this;
    }

    /**
     * Get namedeliveryinfo
     *
     * @return string
     */
    public function getNamedeliveryinfo()
    {
        return $this->namedeliveryinfo;
    }

    /**
     * Set namedeliveryinfo2
     *
     * @param string $namedeliveryinfo2
     *
     * @return Deliveryinfo
     */
    public function setNamedeliveryinfo2($namedeliveryinfo2)
    {
        $this->namedeliveryinfo2 = $namedeliveryinfo2;

        return $this;
    }

    /**
     * Get namedeliveryinfo2
     *
     * @return string
     */
    public function getNamedeliveryinfo2()
    {
        return $this->namedeliveryinfo2;
    }

    /**
     * Set address
     *
     * @param string $address
     *
     * @return Deliveryinfo
     */
    public function setAddress($address)
    {
        $this->address = $address;

        return $this;
    }

    /**
     * Get address
     *
     * @return string
     */
    public function getAddress()
    {
        return $this->address;
    }

    /**
     * Set address2
     *
     * @param string $address2
     *
     * @return Deliveryinfo
     */
    public function setAddress2($address2)
    {
        $this->address2 = $address2;

        return $this;
    }

    /**
     * Get address2
     *
     * @return string
     */
    public function getAddress2()
    {
        return $this->address2;
    }

    /**
     * Set zipcode
     *
     * @param string $zipcode
     *
     * @return Deliveryinfo
     */
    public function setZipcode($zipcode)
    {
        $this->zipcode = $zipcode;

        return $this;
    }

    /**
     * Get zipcode
     *
     * @return string
     */
    public function getZipcode()
    {
        return $this->zipcode;
    }

    /**
     * Set city
     *
     * @param string $city
     *
     * @return Deliveryinfo
     */
    public function setCity($city)
    {
        $this->city = $city;

        return $this;
    }

    /**
     * Get city
     *
     * @return string
     */
    public function getCity()
    {
        return $this->city;
    }

    /**
     * Set country
     *
     * @param string $country
     *
     * @return Deliveryinfo
     */
    public function setCountry($country)
    {
        $this->country = $country;

        return $this;
    }

    /**
     * Get country
     *
     * @return string
     */
    public function getCountry()
    {
        return $this->country;
    }

    /**
     * Set contact
     *
     * @param string $contact
     *
     * @return Deliveryinfo
     */
    public function setContact($contact)
    {
        $this->contact = $contact;

        return $this;
    }

    /**
     * Get contact
     *
     * @return string
     */
    public function getContact()
    {
        return $this->contact;
    }

    /**
     * Set tel
     *
     * @param string $tel
     *
     * @return Deliveryinfo
     */
    public function setTel($tel)
    {
        $this->tel = $tel;

        return $this;
    }

    /**
     * Get tel
     *
     * @return string
     */
    public function getTel()
    {
        return $this->tel;
    }

    /**
     * Set expectedquantity
     *
     * @param string $expectedquantity
     *
     * @return Deliveryinfo
     */
    public function setExpectedquantity($expectedquantity)
    {
        $this->expectedquantity = $expectedquantity;

        return $this;
    }

    /**
     * Get expectedquantity
     *
     * @return string
     */
    public function getExpectedquantity()
    {
        return $this->expectedquantity;
    }

    /**
     * Set comments
     *
     * @param string $comments
     *
     * @return Deliveryinfo
     */
    public function setComments($comments)
    {
        $this->comments = $comments;

        return $this;
    }

    /**
     * Get comments
     *
     * @return string
     */
    public function getComments()
    {
        return $this->comments;
    }

    /**
     * Set deliveryseq
     *
     * @param integer $deliveryseq
     *
     * @return Deliveryinfo
     */
    public function setDeliveryseq($deliveryseq)
    {
        $this->deliveryseq = $deliveryseq;

        return $this;
    }

    /**
     * Get deliveryseq
     *
     * @return integer
     */
    public function getDeliveryseq()
    {
        return $this->deliveryseq;
    }

    /**
     * Set delivererdeliverer
     *
     * @param \Admin\Entity\Deliverer $delivererdeliverer
     *
     * @return Deliveryinfo
     */
    public function setDelivererdeliverer(\Admin\Entity\Deliverer $delivererdeliverer = null)
    {
        $this->delivererdeliverer = $delivererdeliverer;

        return $this;
    }

    /**
     * Get delivererdeliverer
     *
     * @return \Admin\Entity\Deliverer
     */
    public function getDelivererdeliverer()
    {
        return $this->delivererdeliverer;
    }

    /**
     * Set jobjob
     *
     * @param \Admin\Entity\Job $jobjob
     *
     * @return Deliveryinfo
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
