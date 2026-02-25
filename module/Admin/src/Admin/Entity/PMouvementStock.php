<?php

namespace Admin\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * PMouvementStock
 *
 * @ORM\Table(name="p_mouvement_stock", indexes={@ORM\Index(name="fk_p_mouvement_stock_p_tache1_idx", columns={"id_tache"}), @ORM\Index(name="fk_p_mouvement_stock_p_bippage1_idx", columns={"id_bippage"}), @ORM\Index(name="fk_p_mouvement_stock_p_commande1_idx", columns={"id_commande"}), @ORM\Index(name="fk_p_mouvement_stock_p_zone_stock1_idx", columns={"id_zone_stock"})})
 * @ORM\Entity
 */
class PMouvementStock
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
     * @ORM\Column(name="date_mouvement", type="datetime", nullable=true)
     */
    private $dateMouvement;

    /**
     * @var string
     *
     * @ORM\Column(name="type", type="string", length=45, nullable=true)
     */
    private $type;

    /**
     * @var integer
     *
     * @ORM\Column(name="quantite", type="integer", nullable=true)
     */
    private $quantite;

    /**
     * @var string
     *
     * @ORM\Column(name="commentaire", type="string", length=245, nullable=true)
     */
    private $commentaire;

    /**
     * @var \Admin\Entity\PBippage
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\PBippage")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_bippage", referencedColumnName="id")
     * })
     */
    private $idBippage;

    /**
     * @var \Admin\Entity\PCommandeAchat
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\PCommandeAchat")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_commande", referencedColumnName="id")
     * })
     */
    private $idCommande;

    /**
     * @var \Admin\Entity\PTache
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\PTache")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_tache", referencedColumnName="id")
     * })
     */
    private $idTache;

    /**
     * @var \Admin\Entity\PZoneStock
     *
     * @ORM\ManyToOne(targetEntity="Admin\Entity\PZoneStock")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id_zone_stock", referencedColumnName="id")
     * })
     */
    private $idZoneStock;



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
     * Set dateMouvement
     *
     * @param \DateTime $dateMouvement
     *
     * @return PMouvementStock
     */
    public function setDateMouvement($dateMouvement)
    {
        $this->dateMouvement = $dateMouvement;

        return $this;
    }

    /**
     * Get dateMouvement
     *
     * @return \DateTime
     */
    public function getDateMouvement()
    {
        return $this->dateMouvement;
    }

    /**
     * Set type
     *
     * @param string $type
     *
     * @return PMouvementStock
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
     * Set quantite
     *
     * @param integer $quantite
     *
     * @return PMouvementStock
     */
    public function setQuantite($quantite)
    {
        $this->quantite = $quantite;

        return $this;
    }

    /**
     * Get quantite
     *
     * @return integer
     */
    public function getQuantite()
    {
        return $this->quantite;
    }

    /**
     * Set commentaire
     *
     * @param string $commentaire
     *
     * @return PMouvementStock
     */
    public function setCommentaire($commentaire)
    {
        $this->commentaire = $commentaire;

        return $this;
    }

    /**
     * Get commentaire
     *
     * @return string
     */
    public function getCommentaire()
    {
        return $this->commentaire;
    }

    /**
     * Set idBippage
     *
     * @param \Admin\Entity\PBippage $idBippage
     *
     * @return PMouvementStock
     */
    public function setIdBippage(\Admin\Entity\PBippage $idBippage = null)
    {
        $this->idBippage = $idBippage;

        return $this;
    }

    /**
     * Get idBippage
     *
     * @return \Admin\Entity\PBippage
     */
    public function getIdBippage()
    {
        return $this->idBippage;
    }

    /**
     * Set idCommande
     *
     * @param \Admin\Entity\PCommandeAchat $idCommande
     *
     * @return PMouvementStock
     */
    public function setIdCommande(\Admin\Entity\PCommandeAchat $idCommande = null)
    {
        $this->idCommande = $idCommande;

        return $this;
    }

    /**
     * Get idCommande
     *
     * @return \Admin\Entity\PCommandeAchat
     */
    public function getIdCommande()
    {
        return $this->idCommande;
    }

    /**
     * Set idTache
     *
     * @param \Admin\Entity\PTache $idTache
     *
     * @return PMouvementStock
     */
    public function setIdTache(\Admin\Entity\PTache $idTache = null)
    {
        $this->idTache = $idTache;

        return $this;
    }

    /**
     * Get idTache
     *
     * @return \Admin\Entity\PTache
     */
    public function getIdTache()
    {
        return $this->idTache;
    }

    /**
     * Set idZoneStock
     *
     * @param \Admin\Entity\PZoneStock $idZoneStock
     *
     * @return PMouvementStock
     */
    public function setIdZoneStock(\Admin\Entity\PZoneStock $idZoneStock = null)
    {
        $this->idZoneStock = $idZoneStock;

        return $this;
    }

    /**
     * Get idZoneStock
     *
     * @return \Admin\Entity\PZoneStock
     */
    public function getIdZoneStock()
    {
        return $this->idZoneStock;
    }
}
