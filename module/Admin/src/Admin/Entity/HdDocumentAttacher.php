<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdDocumentAttacher
 *
 * @ORM\Table(name="hd_document_attacher")
 * @ORM\Entity
 */
class HdDocumentAttacher
{
    /**
     * @var integer
     *
     * @ORM\Column(name="id", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $id;

    /**
     * @var integer
     *
     * @ORM\Column(name="idjob", type="bigint", nullable=true)
     */
    private $idjob;

    /**
     * @var string
     *
     * @ORM\Column(name="typedocument", type="string", length=255, nullable=true)
     */
    private $typedocument;

    /**
     * @var boolean
     *
     * @ORM\Column(name="issigne", type="boolean", nullable=true)
     */
    private $issigne;

    /**
     * @var string
     *
     * @ORM\Column(name="path", type="string", length=255, nullable=true)
     */
    private $path;

    /**
     * @var string
     *
     * @ORM\Column(name="namedoc", type="string", length=255, nullable=true)
     */
    private $namedoc;

    /**
     * @var string
     *
     * @ORM\Column(name="usergenerated", type="string", length=255, nullable=true)
     */
    private $usergenerated;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="dategenerated", type="datetime", nullable=true)
     */
    private $dategenerated;

    /**
     * @var boolean
     *
     * @ORM\Column(name="isimprimer", type="boolean", nullable=true)
     */
    private $isimprimer;

    /**
     * @var boolean
     *
     * @ORM\Column(name="ispartagefrs", type="boolean", nullable=true)
     */
    private $ispartagefrs = '0';

    /**
     * @var boolean
     *
     * @ORM\Column(name="ispartageclient", type="boolean", nullable=true)
     */
    private $ispartageclient = '0';

    /**
     * @var integer
     *
     * @ORM\Column(name="Idfkuser", type="integer", nullable=true)
     */
    private $idfkuser;

    /**
     * @var integer
     *
     * @ORM\Column(name="idfksupplier", type="integer", nullable=true)
     */
    private $idfksupplier;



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
     * Set idjob
     *
     * @param integer $idjob
     *
     * @return HdDocumentAttacher
     */
    public function setIdjob($idjob)
    {
        $this->idjob = $idjob;

        return $this;
    }

    /**
     * Get idjob
     *
     * @return integer
     */
    public function getIdjob()
    {
        return $this->idjob;
    }

    /**
     * Set typedocument
     *
     * @param string $typedocument
     *
     * @return HdDocumentAttacher
     */
    public function setTypedocument($typedocument)
    {
        $this->typedocument = $typedocument;

        return $this;
    }

    /**
     * Get typedocument
     *
     * @return string
     */
    public function getTypedocument()
    {
        return $this->typedocument;
    }

    /**
     * Set issigne
     *
     * @param boolean $issigne
     *
     * @return HdDocumentAttacher
     */
    public function setIssigne($issigne)
    {
        $this->issigne = $issigne;

        return $this;
    }

    /**
     * Get issigne
     *
     * @return boolean
     */
    public function getIssigne()
    {
        return $this->issigne;
    }

    /**
     * Set path
     *
     * @param string $path
     *
     * @return HdDocumentAttacher
     */
    public function setPath($path)
    {
        $this->path = $path;

        return $this;
    }

    /**
     * Get path
     *
     * @return string
     */
    public function getPath()
    {
        return $this->path;
    }

    /**
     * Set namedoc
     *
     * @param string $namedoc
     *
     * @return HdDocumentAttacher
     */
    public function setNamedoc($namedoc)
    {
        $this->namedoc = $namedoc;

        return $this;
    }

    /**
     * Get namedoc
     *
     * @return string
     */
    public function getNamedoc()
    {
        return $this->namedoc;
    }

    /**
     * Set usergenerated
     *
     * @param string $usergenerated
     *
     * @return HdDocumentAttacher
     */
    public function setUsergenerated($usergenerated)
    {
        $this->usergenerated = $usergenerated;

        return $this;
    }

    /**
     * Get usergenerated
     *
     * @return string
     */
    public function getUsergenerated()
    {
        return $this->usergenerated;
    }

    /**
     * Set dategenerated
     *
     * @param \DateTime $dategenerated
     *
     * @return HdDocumentAttacher
     */
    public function setDategenerated($dategenerated)
    {
        $this->dategenerated = $dategenerated;

        return $this;
    }

    /**
     * Get dategenerated
     *
     * @return \DateTime
     */
    public function getDategenerated()
    {
        return $this->dategenerated;
    }

    /**
     * Set isimprimer
     *
     * @param boolean $isimprimer
     *
     * @return HdDocumentAttacher
     */
    public function setIsimprimer($isimprimer)
    {
        $this->isimprimer = $isimprimer;

        return $this;
    }

    /**
     * Get isimprimer
     *
     * @return boolean
     */
    public function getIsimprimer()
    {
        return $this->isimprimer;
    }

    /**
     * Set ispartagefrs
     *
     * @param boolean $ispartagefrs
     *
     * @return HdDocumentAttacher
     */
    public function setIspartagefrs($ispartagefrs)
    {
        $this->ispartagefrs = $ispartagefrs;

        return $this;
    }

    /**
     * Get ispartagefrs
     *
     * @return boolean
     */
    public function getIspartagefrs()
    {
        return $this->ispartagefrs;
    }

    /**
     * Set ispartageclient
     *
     * @param boolean $ispartageclient
     *
     * @return HdDocumentAttacher
     */
    public function setIspartageclient($ispartageclient)
    {
        $this->ispartageclient = $ispartageclient;

        return $this;
    }

    /**
     * Get ispartageclient
     *
     * @return boolean
     */
    public function getIspartageclient()
    {
        return $this->ispartageclient;
    }

    /**
     * Set idfkuser
     *
     * @param integer $idfkuser
     *
     * @return HdDocumentAttacher
     */
    public function setIdfkuser($idfkuser)
    {
        $this->idfkuser = $idfkuser;

        return $this;
    }

    /**
     * Get idfkuser
     *
     * @return integer
     */
    public function getIdfkuser()
    {
        return $this->idfkuser;
    }

    /**
     * Set idfksupplier
     *
     * @param integer $idfksupplier
     *
     * @return HdDocumentAttacher
     */
    public function setIdfksupplier($idfksupplier)
    {
        $this->idfksupplier = $idfksupplier;

        return $this;
    }

    /**
     * Get idfksupplier
     *
     * @return integer
     */
    public function getIdfksupplier()
    {
        return $this->idfksupplier;
    }
}
