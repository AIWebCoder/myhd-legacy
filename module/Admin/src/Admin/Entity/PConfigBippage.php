<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * PConfigBippage
 *
 * @ORM\Table(name="p_config_bippage", indexes={@ORM\Index(name="fk_p_config_bippage_p_config_bippage1_idx", columns={"id_parent"}), @ORM\Index(name="idPost", columns={"id_post"})})
 * @ORM\Entity
 */
class PConfigBippage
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
     * @ORM\Column(name="libelle", type="string", length=245, nullable=true)
     */
    private $libelle;

    /**
     * @var string
     *
     * @ORM\Column(name="code", type="string", length=245, nullable=true)
     */
    private $code;

    /**
     * @var \Admin\Entity\PConfigBippage
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\PConfigBippage")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_parent", referencedColumnName="id")
     * })
     */
    private $idParent;

    /**
     * @var \Admin\Entity\SpPoste
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\SpPoste")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_post", referencedColumnName="id")
     * })
     */
    private $idPost;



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
     * Set libelle
     *
     * @param string $libelle
     *
     * @return PConfigBippage
     */
    public function setLibelle($libelle)
    {
        $this->libelle = $libelle;

        return $this;
    }

    /**
     * Get libelle
     *
     * @return string
     */
    public function getLibelle()
    {
        return $this->libelle;
    }

    /**
     * Set code
     *
     * @param string $code
     *
     * @return PConfigBippage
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
     * Set idParent
     *
     * @param \Admin\Entity\PConfigBippage $idParent
     *
     * @return PConfigBippage
     */
    public function setIdParent(\Admin\Entity\PConfigBippage $idParent = null)
    {
        $this->idParent = $idParent;

        return $this;
    }

    /**
     * Get idParent
     *
     * @return \Admin\Entity\PConfigBippage
     */
    public function getIdParent()
    {
        return $this->idParent;
    }

    /**
     * Set idPost
     *
     * @param \Admin\Entity\SpPoste $idPost
     *
     * @return PConfigBippage
     */
    public function setIdPost(\Admin\Entity\SpPoste $idPost = null)
    {
        $this->idPost = $idPost;

        return $this;
    }

    /**
     * Get idPost
     *
     * @return \Admin\Entity\SpPoste
     */
    public function getIdPost()
    {
        return $this->idPost;
    }
}
