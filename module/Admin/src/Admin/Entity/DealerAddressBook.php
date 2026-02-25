<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * DealerAddressBook
 *
 * @ORM\Table(name="dealer_address_book")
 * @ORM\Entity
 */
class DealerAddressBook
{
    /**
     * @var integer
     *
     * @ORM\Column(name="idDealerAdressBook", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $iddealeradressbook;

    /**
     * @var string
     *
     * @ORM\Column(name="genderContactDealer", type="string", length=45, nullable=true)
     */
    private $gendercontactdealer;

    /**
     * @var string
     *
     * @ORM\Column(name="firstnameContactDealer", type="string", length=255, nullable=true)
     */
    private $firstnamecontactdealer;

    /**
     * @var string
     *
     * @ORM\Column(name="lastnameContactDealer", type="string", length=255, nullable=true)
     */
    private $lastnamecontactdealer;

    /**
     * @var string
     *
     * @ORM\Column(name="companyContactDealer", type="string", length=255, nullable=true)
     */
    private $companycontactdealer;

    /**
     * @var string
     *
     * @ORM\Column(name="emailContactDealer", type="string", length=255, nullable=true)
     */
    private $emailcontactdealer;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="dateCreationContactDealer", type="datetime", nullable=true)
     */
    private $datecreationcontactdealer;

    /**
     * @var integer
     *
     * @ORM\Column(name="idFkCustomer", type="bigint", nullable=true)
     */
    private $idfkcustomer;



    /**
     * Get iddealeradressbook
     *
     * @return integer
     */
    public function getIddealeradressbook()
    {
        return $this->iddealeradressbook;
    }

    /**
     * Set gendercontactdealer
     *
     * @param string $gendercontactdealer
     *
     * @return DealerAddressBook
     */
    public function setGendercontactdealer($gendercontactdealer)
    {
        $this->gendercontactdealer = $gendercontactdealer;

        return $this;
    }

    /**
     * Get gendercontactdealer
     *
     * @return string
     */
    public function getGendercontactdealer()
    {
        return $this->gendercontactdealer;
    }

    /**
     * Set firstnamecontactdealer
     *
     * @param string $firstnamecontactdealer
     *
     * @return DealerAddressBook
     */
    public function setFirstnamecontactdealer($firstnamecontactdealer)
    {
        $this->firstnamecontactdealer = $firstnamecontactdealer;

        return $this;
    }

    /**
     * Get firstnamecontactdealer
     *
     * @return string
     */
    public function getFirstnamecontactdealer()
    {
        return $this->firstnamecontactdealer;
    }

    /**
     * Set lastnamecontactdealer
     *
     * @param string $lastnamecontactdealer
     *
     * @return DealerAddressBook
     */
    public function setLastnamecontactdealer($lastnamecontactdealer)
    {
        $this->lastnamecontactdealer = $lastnamecontactdealer;

        return $this;
    }

    /**
     * Get lastnamecontactdealer
     *
     * @return string
     */
    public function getLastnamecontactdealer()
    {
        return $this->lastnamecontactdealer;
    }

    /**
     * Set companycontactdealer
     *
     * @param string $companycontactdealer
     *
     * @return DealerAddressBook
     */
    public function setCompanycontactdealer($companycontactdealer)
    {
        $this->companycontactdealer = $companycontactdealer;

        return $this;
    }

    /**
     * Get companycontactdealer
     *
     * @return string
     */
    public function getCompanycontactdealer()
    {
        return $this->companycontactdealer;
    }

    /**
     * Set emailcontactdealer
     *
     * @param string $emailcontactdealer
     *
     * @return DealerAddressBook
     */
    public function setEmailcontactdealer($emailcontactdealer)
    {
        $this->emailcontactdealer = $emailcontactdealer;

        return $this;
    }

    /**
     * Get emailcontactdealer
     *
     * @return string
     */
    public function getEmailcontactdealer()
    {
        return $this->emailcontactdealer;
    }

    /**
     * Set datecreationcontactdealer
     *
     * @param \DateTime $datecreationcontactdealer
     *
     * @return DealerAddressBook
     */
    public function setDatecreationcontactdealer($datecreationcontactdealer)
    {
        $this->datecreationcontactdealer = $datecreationcontactdealer;

        return $this;
    }

    /**
     * Get datecreationcontactdealer
     *
     * @return \DateTime
     */
    public function getDatecreationcontactdealer()
    {
        return $this->datecreationcontactdealer;
    }

    /**
     * Set idfkcustomer
     *
     * @param integer $idfkcustomer
     *
     * @return DealerAddressBook
     */
    public function setIdfkcustomer($idfkcustomer)
    {
        $this->idfkcustomer = $idfkcustomer;

        return $this;
    }

    /**
     * Get idfkcustomer
     *
     * @return integer
     */
    public function getIdfkcustomer()
    {
        return $this->idfkcustomer;
    }
}
