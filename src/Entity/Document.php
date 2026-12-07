<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Link;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model\Operation;
use ApiPlatform\OpenApi\Model\RequestBody;
use App\Api\ApiOperations;
use App\Api\Filters\FolderIdFilter;
use App\Api\State\FolderableItemStateProcessor;
use App\Api\State\PersonalDataStateProcessor;
use App\Controller\Api\UploadDocumentController;
use App\Domain\Anonymization\AnonymizationHelper;
use App\Entity\Interface\ClientResourceInterface;
use App\Entity\Interface\FolderableEntityInterface;
use App\Repository\DocumentRepository;
use App\Validator\Constraints\Folder as AssertFolder;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\SoftDeleteable\Traits\SoftDeleteableEntity;
use MakinaCorpus\DbToolsBundle\Attribute\Anonymize;
use Symfony\Component\Serializer\Annotation\Groups;
use Vich\UploaderBundle\Mapping\Annotation as Vich;

#[ORM\Entity(repositoryClass: DocumentRepository::class)]
#[ORM\Table(name: 'document')]
#[ORM\Index(columns: ['dossier_id'], name: 'IDX_D8698A76611C0C56')]
#[ORM\Index(columns: ['beneficiaire_id'], name: 'IDX_D8698A765AF81F68')]
#[ORM\Index(columns: ['deposePar_id'], name: 'IDX_D8698A76F2AB781')]
#[Vich\Uploadable]
#[ApiResource(
    operations: [
        new Delete(security: "is_granted('DELETE', object) and is_granted('ROLE_USER')"),
        new Get(security: "is_granted('UPDATE', object) and is_granted('ROLE_USER')"),
        new GetCollection(security: "is_granted('ROLE_USER')"),
        new Patch(
            security: "is_granted('UPDATE', object) and is_granted('ROLE_USER')",
            processor: FolderableItemStateProcessor::class,
            // Prevents moving an item to another beneficiary (or into another beneficiary's folder) through IRIs
            securityPostDenormalize: "is_granted('UPDATE', object) and object.getBeneficiaire() === previous_object.getBeneficiaire() and (object.getDossier() === null or object.getDossier().getBeneficiaire() === object.getBeneficiaire())",
        ),
        new Patch(
            uriTemplate: '/documents/{id}/toggle-visibility',
            // TOGGLE_VISIBILITY forbids sharing a document inside a private folder, but only handles user tokens
            security: "is_granted('ROLE_USER') ? is_granted('TOGGLE_VISIBILITY', object) : is_granted('UPDATE', object)",
            name: ApiOperations::TOGGLE_VISIBILITY.'_document',
            processor: PersonalDataStateProcessor::class
        ),
        new Post(
            controller: UploadDocumentController::class,
            openapi: new Operation(
                tags: ['Documents'],
                requestBody: new RequestBody(
                    content: new \ArrayObject([
                        'multipart/form-data' => [
                            'schema' => [
                                'type' => 'object',
                                'properties' => [
                                    'file' => ['type' => 'file'],
                                    'distant_id' => ['type' => 'string', 'format' => 'string'],
                                    'beneficiary_id' => ['type' => 'string', 'format' => 'string'],
                                    'folder_id' => ['type' => 'string', 'format' => 'string'],
                                ],
                            ],
                        ],
                    ])
                )
            ),
            security: "is_granted('ROLE_OAUTH2_DOCUMENTS_CREATE') or is_granted('ROLE_USER')",
            deserialize: false,
        ),
    ],
    normalizationContext: ['groups' => ['v3:document:read']],
    denormalizationContext: ['groups' => ['v3:document:write']],
    openapi: new Operation(
        tags: ['Documents'],
    ),
)]
#[ApiFilter(FolderIdFilter::class, properties: ['folderId' => 'exact'])]
#[ApiResource(
    uriTemplate: '/beneficiaries/{id}/documents',
    operations: [new GetCollection()],
    uriVariables: [
        'id' => new Link(
            fromProperty: 'documents',
            fromClass: Beneficiaire::class,
            security: "is_granted('ROLE_OAUTH2_DOCUMENTS_READ') or is_granted('UPDATE', beneficiary)",
            securityObjectName: 'beneficiary',
        ),
    ],
    normalizationContext: ['groups' => ['v3:document:read']],
    denormalizationContext: ['groups' => ['v3:document:write']],
    openapi: new Operation(
        tags: ['Documents'],
    ),
    security: "is_granted('ROLE_OAUTH2_DOCUMENTS_READ') or is_granted('ROLE_USER')",
)]
class Document extends DonneePersonnelle implements FolderableEntityInterface, ClientResourceInterface
{
    use SoftDeleteableEntity;

    public const array BROWSER_EXTENSIONS_NOT_VIEWABLE = ['doc', 'docx', 'txt', 'odt', 'xls', 'xlsx', 'csv'];
    public const array BROWSER_EXTENSIONS_VIEWABLE = ['jpg', 'jpeg', 'pdf', 'gif', 'png'];
    public const array ALLOWED_FILE_EXTENSIONS = [...self::BROWSER_EXTENSIONS_NOT_VIEWABLE, ...self::BROWSER_EXTENSIONS_VIEWABLE];
    final public const int NAME_MAX_LENGTH = 128;
    /** Validation group of the name length rule, left out of the third-party apps (API v3, Rosalie) */
    final public const string NAME_VALIDATION_GROUP = 'document_name';

    protected ?\DateTime $dateEmission = null;

    #[ORM\ManyToOne(targetEntity: Dossier::class, inversedBy: 'documents')]
    #[ORM\JoinColumn(name: 'dossier_id', referencedColumnName: 'id')]
    #[Groups(['v3:document:write', 'v3:document:read'])]
    #[AssertFolder\SameBeneficiaryAsFolder]
    protected ?Dossier $dossier = null;

    #[ORM\Column(name: 'extension', type: 'string', length: 255, nullable: true)]
    #[Groups(['document:read', 'read-personal-data', 'read-personal-data-v2', 'v3:document:read'])]
    #[Anonymize('string', options: ['sample' => [AnonymizationHelper::ANONYMIZED_DOCUMENT_EXTENSION]])]
    protected string $extension = '';

    #[ORM\Column(name: 'taille', type: 'integer', nullable: false)]
    protected ?int $taille = null;

    #[Groups(['document:read', 'read-personal-data', 'read-personal-data-v2', 'v3:document:read'])]
    protected ?string $url = null;

    #[Groups(['document:read', 'read-personal-data', 'read-personal-data-v2', 'v3:document:read'])]
    protected ?string $deleteUrl = null;

    #[Groups(['document:read', 'read-personal-data', 'read-personal-data-v2', 'v3:document:read'])]
    protected ?string $thumb = null;

    #[Groups(['document:read', 'read-personal-data', 'read-personal-data-v2', 'v3:document:read'])]
    private bool $isFolder = false;

    #[Groups(['document:read', 'v3:document:read'])]
    private ?string $presignedUrl = null;

    #[Groups(['document:read', 'v3:document:read'])]
    private ?string $thumbnailPresignedUrl = null;

    #[ORM\Column(name: 'objectKey', type: 'string', length: 255, nullable: true)]
    #[Groups(['document:read', 'v3:document:read'])]
    #[Anonymize('string', options: ['sample' => [AnonymizationHelper::ANONYMIZED_DOCUMENT_OBJECT_KEY]])]
    private ?string $objectKey = '';

    #[ORM\Column(name: 'thumbnailKey', type: 'string', length: 255, nullable: true)]
    #[Groups(['document:read', 'v3:document:read'])]
    #[Anonymize('string', options: ['sample' => [AnonymizationHelper::ANONYMIZED_DOCUMENT_THUMBNAIL_KEY]])]
    private ?string $thumbnailKey = null;

    #[ORM\ManyToOne(targetEntity: Beneficiaire::class, inversedBy: 'documents')]
    #[ORM\JoinColumn(name: 'beneficiaire_id', referencedColumnName: 'id', nullable: false)]
    protected ?Beneficiaire $beneficiaire = null;

    #[Groups(['document:read', 'read-personal-data', 'v3:document:read'])]
    private ?string $renameUrl = null;

    #[Groups(['document:read', 'read-personal-data', 'v3:document:read'])]
    private ?string $toggleAccessUrl = null;

    #[Groups(['document:read', 'read-personal-data', 'write-personal-data', 'read-personal-data-v2', 'v3:document:read', 'v3:document:write'])]
    private ?int $folderId = null;

    #[Groups(['document:read', 'read-personal-data', 'read-personal-data-v2', 'v3:document:read'])]
    private ?string $deposeParFullName = null;

    #[ORM\OneToMany(mappedBy: 'document', targetEntity: SharedDocument::class, cascade: ['remove'])]
    #[ORM\JoinColumn(name: 'shared_document_id', referencedColumnName: 'id')]
    private Collection $sharedDocuments;

    #[ORM\OneToMany(mappedBy: 'document', targetEntity: Creator::class, cascade: ['persist', 'remove'])]
    protected Collection $creators;

    public function __construct()
    {
        parent::__construct();
        $this->sharedDocuments = new ArrayCollection();
        $this->createdAt = new \DateTime();
        $this->updatedAt = new \DateTime();
    }

    public function getDossier(): ?Dossier
    {
        return $this->dossier;
    }

    public function setDossier(?Dossier $dossier = null): self
    {
        $this->dossier = $dossier;

        return $this;
    }

    public function getExtension(): string
    {
        return $this->extension;
    }

    public function setExtension(string $extension): self
    {
        $this->extension = $extension;

        return $this;
    }

    public function getTaille(): ?int
    {
        return $this->taille;
    }

    public function setTaille(int $taille): self
    {
        $this->taille = $taille;

        return $this;
    }

    public function getNameWithoutExtension(): string
    {
        return self::removeExtension((string) $this->nom);
    }

    public static function removeExtension(string $name): string
    {
        $matches = [];

        return preg_match('#(.+)\\.[a-z0-9]{2,4}$#i', $name, $matches) ? $matches[1] : $name;
    }

    public function getDateEmission(): ?\DateTime
    {
        return $this->dateEmission;
    }

    public function setDateEmission(\DateTime $dateEmission): self
    {
        $this->dateEmission = $dateEmission;

        return $this;
    }

    public function getUrl(): ?string
    {
        return $this->url;
    }

    public function setUrl(string $url): self
    {
        $this->url = $url;

        return $this;
    }

    public function getThumb(): string
    {
        return $this->thumb ?? '';
    }

    public function setThumb(string $thumb): self
    {
        $this->thumb = $thumb;

        return $this;
    }

    public function getIsFolder(): bool
    {
        return false;
    }

    /**
     * Specify data which should be serialized to JSON.
     *
     * @see https://php.net/manual/en/jsonserializable.jsonserialize.php
     *
     * @return mixed data which can be serialized by <b>json_encode</b>,
     *               which is a value of any type other than a resource
     *
     * @since 5.4.0
     */
    #[\Override]
    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'b_prive' => $this->bPrive,
            'nom' => $this->nom,
            'created_at' => $this->createdAt->format(\DateTimeInterface::W3C),
            'updated_at' => $this->updatedAt->format(\DateTimeInterface::W3C),
            'url' => $this->url,
            'thumb' => $this->thumb,
            'delete_url' => $this->deleteUrl,
            'rename_url' => $this->renameUrl,
            'toggle_access_url' => $this->toggleAccessUrl,
            'is_folder' => $this->getIsFolder(),
            'extension' => $this->extension,
            'folder_id' => $this->dossier?->getId(),
            'beneficiaire' => ['id' => $this->beneficiaire->getId()],
            'depose_par_full_name' => $this->getCreatorUserFullName(),
            'beneficiaire_id' => $this->getBeneficiaire()->getId(),
            'object_key' => $this->objectKey,
            'thumbnail_key' => $this->thumbnailKey,
            'isShared' => $this->isCurrentlyShared(),
            'daysBeforeSharingExpires' => $this->getDaysBeforeSharingExpires(),
        ];
    }

    public function getActiveSharedDocuments(): Collection
    {
        return $this->sharedDocuments->filter(fn (SharedDocument $sharedDocument) => !$sharedDocument->isExpired());
    }

    public function isCurrentlyShared(): int
    {
        return $this->getActiveSharedDocuments()->count() > 0;
    }

    public function getDaysBeforeSharingExpires(): int
    {
        return max([0, ...$this->getActiveSharedDocuments()->map(fn (SharedDocument $sharedDocument) => round(($sharedDocument->getExpirationDate()->getTimestamp() - time()) / 86400))->toArray()]);
    }

    public function getNomSubstr(): string
    {
        if (null !== $this->nom) {
            if (20 < strlen($this->nom)) {
                return substr($this->nom, 0, 20).'...';
            }

            return $this->nom;
        }

        return '';
    }

    public function getObjectKey(): ?string
    {
        return $this->objectKey;
    }

    public function setObjectKey(string $objectKey): self
    {
        $this->objectKey = $objectKey;

        return $this;
    }

    public function getThumbnailKey(): ?string
    {
        return $this->thumbnailKey;
    }

    public function setThumbnailKey(?string $thumbnailKey = null): self
    {
        $this->thumbnailKey = $thumbnailKey;

        return $this;
    }

    public function getDeleteUrl(): ?string
    {
        return $this->deleteUrl;
    }

    public function setDeleteUrl(string $deleteUrl): void
    {
        $this->deleteUrl = $deleteUrl;
    }

    public function getPresignedUrl(): ?string
    {
        return $this->presignedUrl;
    }

    public function setPresignedUrl(string $presignedUrl): self
    {
        $this->presignedUrl = $presignedUrl;

        return $this;
    }

    public function getThumbnailPresignedUrl(): ?string
    {
        return $this->thumbnailPresignedUrl;
    }

    public function setThumbnailPresignedUrl(?string $thumbnailPresignedUrl = null): self
    {
        $this->thumbnailPresignedUrl = $thumbnailPresignedUrl;

        return $this;
    }

    public function getRenameUrl(): string
    {
        return $this->renameUrl;
    }

    public function setRenameUrl(string $renameUrl): self
    {
        $this->renameUrl = $renameUrl;

        return $this;
    }

    public function getToggleAccessUrl(): string
    {
        return $this->toggleAccessUrl;
    }

    public function setToggleAccessUrl(string $toggleAccessUrl): Document
    {
        $this->toggleAccessUrl = $toggleAccessUrl;

        return $this;
    }

    public function getFolderId(): ?int
    {
        return $this->dossier?->getId();
    }

    public function setFolderId(?int $folderId): self
    {
        $this->folderId = $folderId;

        return $this;
    }

    public function getDeposeParFullName(): ?string
    {
        return $this->getCreatorUserFullName();
    }

    #[\Override]
    public function hasParentFolder(): bool
    {
        return null !== $this->getDossier();
    }

    #[\Override]
    public function canToggleVisibility(): bool
    {
        return !$this->hasParentFolder() || !$this->getDossier()->isPrivate();
    }

    #[\Override]
    public function move(?Dossier $parentFolder): void
    {
        $this->setDossier($parentFolder);
        $parentFolder?->addDocument($this);

        if ($parentFolder?->isPrivate()) {
            $this->makePrivate();
        }
    }

    #[\Override]
    public function getExternalLinks(): Collection
    {
        return $this->beneficiaire?->getExternalLinks();
    }

    #[\Override]
    public function hasExternalLinkForClient(Client $client): bool
    {
        return $this->beneficiaire?->hasExternalLinkForClient($client);
    }

    #[\Override]
    public function getExternalLinkForClient(Client $client): ?ClientEntity
    {
        return $this->beneficiaire?->getExternalLinkForClient($client);
    }

    #[\Override]
    public function getScopeName(): string
    {
        return 'DOCUMENTS';
    }
}
