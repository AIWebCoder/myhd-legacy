<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * PfConfigEtiq
 *
 * @ORM\Table(name="pf_config_etiq")
 * @ORM\Entity
 */
class PfConfigEtiq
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
     * @var string
     *
     * @ORM\Column(name="format", type="string", length=254, nullable=true)
     */
    private $format;

    /**
     * @var string
     *
     * @ORM\Column(name="quantite", type="string", length=254, nullable=true)
     */
    private $quantite;

    /**
     * @var string
     *
     * @ORM\Column(name="poids", type="string", length=254, nullable=true)
     */
    private $poids;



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
     * Set format
     *
     * @param string $format
     *
     * @return PfConfigEtiq
     */
    public function setFormat($format)
    {
        $this->format = $format;

        return $this;
    }

    /**
     * Get format
     *
     * @return string
     */
    public function getFormat()
    {
        return $this->format;
    }

    /**
     * Set quantite
     *
     * @param string $quantite
     *
     * @return PfConfigEtiq
     */
    public function setQuantite($quantite)
    {
        $this->quantite = $quantite;

        return $this;
    }

    /**
     * Get quantite
     *
     * @return string
     */
    public function getQuantite()
    {
        return $this->quantite;
    }

    /**
     * Set poids
     *
     * @param string $poids
     *
     * @return PfConfigEtiq
     */
    public function setPoids($poids)
    {
        $this->poids = $poids;

        return $this;
    }

    /**
     * Get poids
     *
     * @return string
     */
    public function getPoids()
    {
        return $this->poids;
    }
}
