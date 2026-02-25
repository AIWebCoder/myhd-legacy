<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdMarkTrack
 *
 * @ORM\Table(name="hd_mark_track", indexes={@ORM\Index(name="id_mark_customer", columns={"id_mark_customer"}), @ORM\Index(name="id_mark_link", columns={"id_mark_link"})})
 * @ORM\Entity
 */
class HdMarkTrack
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
     * @var \DateTime
     *
     * @ORM\Column(name="date_clic", type="datetime", nullable=false)
     */
    private $dateClic;

    /**
     * @var string
     *
     * @ORM\Column(name="adresse_ip", type="string", length=55, nullable=true)
     */
    private $adresseIp;
    
    /**
     * @var string
     *
     * @ORM\Column(name="info_server", type="text", length=65535, nullable=true)
     */
    private $infoServer;
    
    /**
     * @var \Admin\Entity\HdMarkCustomer
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\HdMarkCustomer")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_mark_customer", referencedColumnName="id")
     * })
     */
    private $idMarkCustomer;

    /**
     * @var \Admin\Entity\HdMarkLink
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\HdMarkLink")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_mark_link", referencedColumnName="id")
     * })
     */
    private $idMarkLink;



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
     * Set dateClic
     *
     * @param integer $dateClic
     *
     * @return HdMarkTrack
     */
    public function setDateClic($dateClic)
    {
        $this->dateClic = $dateClic;

        return $this;
    }

    /**
     * Get dateClic
     *
     * @return integer
     */
    public function getDateClic()
    {
        return $this->dateClic;
    }

    /**
     * Set adresseIp
     *
     * @param string $adresseIp
     * @return HdMarkTrack
     */
    public function setAdresseIp($adresseIp)
    {
    	$this->adresseIp = $adresseIp;
    
    	return $this;
    }
    
    /**
     * Get adresseIp
     *
     * @return string
     */
    public function getAdresseIp()
    {
    	return $this->adresseIp;
    }
    
    /**
     * Set infoServer
     *
     * @param string $infoServer
     * @return HdMarkTrack
     */
    public function setInfoServer($infoServer)
    {
    	$this->infoServer = $infoServer;
    
    	return $this;
    }
    
    /**
     * Get infoServer
     *
     * @return string
     */
    public function getInfoServer()
    {
    	return $this->infoServer;
    }
    
    /**
     * Set idMarkCustomer
     *
     * @param \Admin\Entity\HdMarkCustomer $idMarkCustomer
     *
     * @return HdMarkTrack
     */
    public function setIdMarkCustomer(\Admin\Entity\HdMarkCustomer $idMarkCustomer = null)
    {
        $this->idMarkCustomer = $idMarkCustomer;

        return $this;
    }

    /**
     * Get idMarkCustomer
     *
     * @return \Admin\Entity\HdMarkCustomer
     */
    public function getIdMarkCustomer()
    {
        return $this->idMarkCustomer;
    }

    /**
     * Set idMarkLink
     *
     * @param \Admin\Entity\HdMarkLink $idMarkLink
     *
     * @return HdMarkTrack
     */
    public function setIdMarkLink(\Admin\Entity\HdMarkLink $idMarkLink = null)
    {
        $this->idMarkLink = $idMarkLink;

        return $this;
    }

    /**
     * Get idMarkLink
     *
     * @return \Admin\Entity\HdMarkLink
     */
    public function getIdMarkLink()
    {
        return $this->idMarkLink;
    }
}
