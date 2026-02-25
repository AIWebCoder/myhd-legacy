<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * HdWcSettings
 *
 * @ORM\Table(name="hd_wc_settings")
 * @ORM\Entity
 */
class HdWcSettings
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
     * @ORM\Column(name="type", type="string", length=45, nullable=false)
     */
    private $type;

    /**
     * @var integer
     *
     * @ORM\Column(name="wc_id_product", type="bigint", nullable=false)
     */
    private $wcIdProduct;

    /**
     * @var string
     *
     * @ORM\Column(name="wc_name_product", type="string", length=255, nullable=false)
     */
    private $wcNameProduct;

    /**
     * @var string
     *
     * @ORM\Column(name="code_frs", type="string", length=45, nullable=false)
     */
    private $codeFrs;

    /**
     * @var string
     *
     * @ORM\Column(name="code_client", type="string", length=45, nullable=false)
     */
    private $codeClient;

    /**
     * @var string
     *
     * @ORM\Column(name="code_frs_sous_traitant", type="string", length=45, nullable=false)
     */
    private $codeFrsSousTraitant;

    /**
     * @var string
     *
     * @ORM\Column(name="code_project_manager", type="string", length=45, nullable=false)
     */
    private $codeProjectManager;

    /**
     * @var integer
     *
     * @ORM\Column(name="currency_id", type="integer", nullable=false)
     */
    private $currencyId;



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
     * Set type
     *
     * @param string $type
     *
     * @return HdWcSettings
     */
    public function setType($type)
    {
        $this->type = $type;

        return $this;
    }

    /**
     * Get type
     *
     * @return string
     */
    public function getType()
    {
        return $this->type;
    }

    /**
     * Set wcIdProduct
     *
     * @param integer $wcIdProduct
     *
     * @return HdWcSettings
     */
    public function setWcIdProduct($wcIdProduct)
    {
        $this->wcIdProduct = $wcIdProduct;

        return $this;
    }

    /**
     * Get wcIdProduct
     *
     * @return integer
     */
    public function getWcIdProduct()
    {
        return $this->wcIdProduct;
    }

    /**
     * Set wcNameProduct
     *
     * @param string $wcNameProduct
     *
     * @return HdWcSettings
     */
    public function setWcNameProduct($wcNameProduct)
    {
        $this->wcNameProduct = $wcNameProduct;

        return $this;
    }

    /**
     * Get wcNameProduct
     *
     * @return string
     */
    public function getWcNameProduct()
    {
        return $this->wcNameProduct;
    }

    /**
     * Set codeFrs
     *
     * @param string $codeFrs
     *
     * @return HdWcSettings
     */
    public function setCodeFrs($codeFrs)
    {
        $this->codeFrs = $codeFrs;

        return $this;
    }

    /**
     * Get codeFrs
     *
     * @return string
     */
    public function getCodeFrs()
    {
        return $this->codeFrs;
    }

    /**
     * Set codeClient
     *
     * @param string $codeClient
     *
     * @return HdWcSettings
     */
    public function setCodeClient($codeClient)
    {
        $this->codeClient = $codeClient;

        return $this;
    }

    /**
     * Get codeClient
     *
     * @return string
     */
    public function getCodeClient()
    {
        return $this->codeClient;
    }

    /**
     * Set codeFrsSousTraitant
     *
     * @param string $codeFrsSousTraitant
     *
     * @return HdWcSettings
     */
    public function setCodeFrsSousTraitant($codeFrsSousTraitant)
    {
        $this->codeFrsSousTraitant = $codeFrsSousTraitant;

        return $this;
    }

    /**
     * Get codeFrsSousTraitant
     *
     * @return string
     */
    public function getCodeFrsSousTraitant()
    {
        return $this->codeFrsSousTraitant;
    }

    /**
     * Set codeProjectManager
     *
     * @param string $codeProjectManager
     *
     * @return HdWcSettings
     */
    public function setCodeProjectManager($codeProjectManager)
    {
        $this->codeProjectManager = $codeProjectManager;

        return $this;
    }

    /**
     * Get codeProjectManager
     *
     * @return string
     */
    public function getCodeProjectManager()
    {
        return $this->codeProjectManager;
    }

    /**
     * Set currencyId
     *
     * @param integer $currencyId
     *
     * @return HdWcSettings
     */
    public function setCurrencyId($currencyId)
    {
        $this->currencyId = $currencyId;

        return $this;
    }

    /**
     * Get currencyId
     *
     * @return integer
     */
    public function getCurrencyId()
    {
        return $this->currencyId;
    }
}
