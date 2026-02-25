<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Deliveryaddress
 *
 * @ORM\Table(name="deliveryaddress", indexes={@ORM\Index(name="customer_idCustomer", columns={"customer_idCustomer"})})
 * @ORM\Entity
 */
class Deliveryaddress
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idDeliveryAdress", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $iddeliveryadress;

    /**
     * @var string
     *
     * @ORM\Column(name="seq", type="string", length=45, nullable=true)
     */
    private $seq;

    /**
     * @var string
     *
     * @ORM\Column(name="thirdPartyCode", type="string", length=45, nullable=true)
     */
    private $thirdpartycode;

    /**
     * @var string
     *
     * @ORM\Column(name="orderDeliveryAdress", type="string", length=45, nullable=true)
     */
    private $orderdeliveryadress;

    /**
     * @var string
     *
     * @ORM\Column(name="nameDeliveryaddress", type="string", length=255, nullable=true)
     */
    private $namedeliveryaddress;

    /**
     * @var string
     *
     * @ORM\Column(name="nameDeliveryaddress_2", type="string", length=255, nullable=true)
     */
    private $namedeliveryaddress2;

    /**
     * @var string
     *
     * @ORM\Column(name="address", type="text", length=65535, nullable=true)
     */
    private $address;

    /**
     * @var string
     *
     * @ORM\Column(name="address_2", type="text", length=65535, nullable=true)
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
     * @ORM\Column(name="city", type="string", length=45, nullable=true)
     */
    private $city;

    /**
     * @var string
     *
     * @ORM\Column(name="country", type="string", length=45, nullable=true)
     */
    private $country;

    /**
     * @var string
     *
     * @ORM\Column(name="tel", type="string", length=255, nullable=true)
     */
    private $tel;

    /**
     * @var \Admin\Entity\Customer
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\Customer")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="customer_idCustomer", referencedColumnName="idCustomer")
     * })
     */
    private $customercustomer;



    /**
     * Get iddeliveryadress
     *
     * @return integer
     */
    public function getIddeliveryadress()
    {
        return $this->iddeliveryadress;
    }

    /**
     * Set seq
     *
     * @param string $seq
     *
     * @return Deliveryaddress
     */
    public function setSeq($seq)
    {
        $this->seq = $seq;

        return $this;
    }

    /**
     * Get seq
     *
     * @return string
     */
    public function getSeq()
    {
        return $this->seq;
    }

    /**
     * Set thirdpartycode
     *
     * @param string $thirdpartycode
     *
     * @return Deliveryaddress
     */
    public function setThirdpartycode($thirdpartycode)
    {
        $this->thirdpartycode = $thirdpartycode;

        return $this;
    }

    /**
     * Get thirdpartycode
     *
     * @return string
     */
    public function getThirdpartycode()
    {
        return $this->thirdpartycode;
    }

    /**
     * Set orderdeliveryadress
     *
     * @param string $orderdeliveryadress
     *
     * @return Deliveryaddress
     */
    public function setOrderdeliveryadress($orderdeliveryadress)
    {
        $this->orderdeliveryadress = $orderdeliveryadress;

        return $this;
    }

    /**
     * Get orderdeliveryadress
     *
     * @return string
     */
    public function getOrderdeliveryadress()
    {
        return $this->orderdeliveryadress;
    }

    /**
     * Set namedeliveryaddress
     *
     * @param string $namedeliveryaddress
     *
     * @return Deliveryaddress
     */
    public function setNamedeliveryaddress($namedeliveryaddress)
    {
        $this->namedeliveryaddress = $namedeliveryaddress;

        return $this;
    }

    /**
     * Get namedeliveryaddress
     *
     * @return string
     */
    public function getNamedeliveryaddress()
    {
        return $this->namedeliveryaddress;
    }

    /**
     * Set namedeliveryaddress2
     *
     * @param string $namedeliveryaddress2
     *
     * @return Deliveryaddress
     */
    public function setNamedeliveryaddress2($namedeliveryaddress2)
    {
        $this->namedeliveryaddress2 = $namedeliveryaddress2;

        return $this;
    }

    /**
     * Get namedeliveryaddress2
     *
     * @return string
     */
    public function getNamedeliveryaddress2()
    {
        return $this->namedeliveryaddress2;
    }

    /**
     * Set address
     *
     * @param string $address
     *
     * @return Deliveryaddress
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
     * @return Deliveryaddress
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
     * @return Deliveryaddress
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
     * @return Deliveryaddress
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
     * @return Deliveryaddress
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
     * Set tel
     *
     * @param string $tel
     *
     * @return Deliveryaddress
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
     * Set customercustomer
     *
     * @param \Admin\Entity\Customer $customercustomer
     *
     * @return Deliveryaddress
     */
    public function setCustomercustomer(\Admin\Entity\Customer $customercustomer = null)
    {
        $this->customercustomer = $customercustomer;

        return $this;
    }

    /**
     * Get customercustomer
     *
     * @return \Admin\Entity\Customer
     */
    public function getCustomercustomer()
    {
        return $this->customercustomer;
    }
}
