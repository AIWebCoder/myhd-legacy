<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdProjectManagers
 *
 * @ORM\Table(name="hd_project_managers")
 * @ORM\Entity
 */
class HdProjectManagers
{
    /**
     * @var integer
     *
     * @ORM\Column(name="id", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $id;

    /**
     * @var string
     *
     * @ORM\Column(name="code", type="string", length=255, nullable=false)
     */
    private $code;

    /**
     * @var string
     *
     * @ORM\Column(name="name", type="string", length=255, nullable=false)
     */
    private $name;

    /**
     * @var string
     *
     * @ORM\Column(name="manager_name", type="string", length=255, nullable=true)
     */
    private $managerName;

    /**
     * @var string
     *
     * @ORM\Column(name="phone_number", type="string", length=45, nullable=true)
     */
    private $phoneNumber;

    /**
     * @var string
     *
     * @ORM\Column(name="adress_one", type="text", length=65535, nullable=true)
     */
    private $adressOne;

    /**
     * @var string
     *
     * @ORM\Column(name="adress_two", type="text", length=65535, nullable=true)
     */
    private $adressTwo;

    /**
     * @var string
     *
     * @ORM\Column(name="country", type="string", length=45, nullable=true)
     */
    private $country;

    /**
     * @var string
     *
     * @ORM\Column(name="pdf_header", type="text", length=65535, nullable=true)
     */
    private $pdfHeader;

    /**
     * @var string
     *
     * @ORM\Column(name="pdf_infos_header", type="text", length=65535, nullable=true)
     */
    private $pdfInfosHeader;



    /**
     * Get id
     *
     * @return integer 
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Set code
     *
     * @param string $code
     * @return HdProjectManagers
     */
    public function setCode($code)
    {
        $this->code = $code;

        return $this;
    }

    /**
     * Get code
     *
     * @return string 
     */
    public function getCode()
    {
        return $this->code;
    }

    /**
     * Set name
     *
     * @param string $name
     * @return HdProjectManagers
     */
    public function setName($name)
    {
        $this->name = $name;

        return $this;
    }

    /**
     * Get name
     *
     * @return string 
     */
    public function getName()
    {
        return $this->name;
    }

    /**
     * Set managerName
     *
     * @param string $managerName
     * @return HdProjectManagers
     */
    public function setManagerName($managerName)
    {
        $this->managerName = $managerName;

        return $this;
    }

    /**
     * Get managerName
     *
     * @return string 
     */
    public function getManagerName()
    {
        return $this->managerName;
    }

    /**
     * Set phoneNumber
     *
     * @param string $phoneNumber
     * @return HdProjectManagers
     */
    public function setPhoneNumber($phoneNumber)
    {
        $this->phoneNumber = $phoneNumber;

        return $this;
    }

    /**
     * Get phoneNumber
     *
     * @return string 
     */
    public function getPhoneNumber()
    {
        return $this->phoneNumber;
    }

    /**
     * Set adressOne
     *
     * @param string $adressOne
     * @return HdProjectManagers
     */
    public function setAdressOne($adressOne)
    {
        $this->adressOne = $adressOne;

        return $this;
    }

    /**
     * Get adressOne
     *
     * @return string 
     */
    public function getAdressOne()
    {
        return $this->adressOne;
    }

    /**
     * Set adressTwo
     *
     * @param string $adressTwo
     * @return HdProjectManagers
     */
    public function setAdressTwo($adressTwo)
    {
        $this->adressTwo = $adressTwo;

        return $this;
    }

    /**
     * Get adressTwo
     *
     * @return string 
     */
    public function getAdressTwo()
    {
        return $this->adressTwo;
    }

    /**
     * Set country
     *
     * @param string $country
     * @return HdProjectManagers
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
     * Set pdfHeader
     *
     * @param string $pdfHeader
     * @return HdProjectManagers
     */
    public function setPdfHeader($pdfHeader)
    {
        $this->pdfHeader = $pdfHeader;

        return $this;
    }

    /**
     * Get pdfHeader
     *
     * @return string 
     */
    public function getPdfHeader()
    {
        return $this->pdfHeader;
    }

    /**
     * Set pdfInfosHeader
     *
     * @param string $pdfInfosHeader
     * @return HdProjectManagers
     */
    public function setPdfInfosHeader($pdfInfosHeader)
    {
        $this->pdfInfosHeader = $pdfInfosHeader;

        return $this;
    }

    /**
     * Get pdfInfosHeader
     *
     * @return string 
     */
    public function getPdfInfosHeader()
    {
        return $this->pdfInfosHeader;
    }
}
