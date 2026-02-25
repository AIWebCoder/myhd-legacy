<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * PProductIntraprint
 *
 * @ORM\Table(name="p_product_intraprint")
 * @ORM\Entity
 */
class PProductIntraprint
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
     * @ORM\Column(name="code", type="string", length=255, nullable=false)
     */
    private $code;

    /**
     * @var string
     *
     * @ORM\Column(name="label", type="string", length=255, nullable=false)
     */
    private $label;

    /**
     * @var integer
     *
     * @ORM\Column(name="quantiteSeuil", type="integer", nullable=false)
     */
    private $quantiteseuil = '0';

    /**
     * @var integer
     *
     * @ORM\Column(name="delaiMin", type="integer", nullable=false)
     */
    private $delaimin = '0';

    /**
     * @var integer
     *
     * @ORM\Column(name="delaiMax", type="integer", nullable=false)
     */
    private $delaimax = '0';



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
     *
     * @return PProductIntraprint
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
     * Set label
     *
     * @param string $label
     *
     * @return PProductIntraprint
     */
    public function setLabel($label)
    {
        $this->label = $label;

        return $this;
    }

    /**
     * Get label
     *
     * @return string
     */
    public function getLabel()
    {
        return $this->label;
    }

    /**
     * Set quantiteseuil
     *
     * @param integer $quantiteseuil
     *
     * @return PProductIntraprint
     */
    public function setQuantiteseuil($quantiteseuil)
    {
        $this->quantiteseuil = $quantiteseuil;

        return $this;
    }

    /**
     * Get quantiteseuil
     *
     * @return integer
     */
    public function getQuantiteseuil()
    {
        return $this->quantiteseuil;
    }

    /**
     * Set delaimin
     *
     * @param integer $delaimin
     *
     * @return PProductIntraprint
     */
    public function setDelaimin($delaimin)
    {
        $this->delaimin = $delaimin;

        return $this;
    }

    /**
     * Get delaimin
     *
     * @return integer
     */
    public function getDelaimin()
    {
        return $this->delaimin;
    }

    /**
     * Set delaimax
     *
     * @param integer $delaimax
     *
     * @return PProductIntraprint
     */
    public function setDelaimax($delaimax)
    {
        $this->delaimax = $delaimax;

        return $this;
    }

    /**
     * Get delaimax
     *
     * @return integer
     */
    public function getDelaimax()
    {
        return $this->delaimax;
    }
}
