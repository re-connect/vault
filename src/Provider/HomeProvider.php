<?php

namespace App\Provider;

class HomeProvider
{
    protected const DEFAULT_IMG_CLASS = 'box-shadow-light-blue w-100';

    public const VAULT_FEATURES_CONTENT = [
        [
            'title' => 'cfn_complete_secure_title',
            'text' => 'cfn_complete_secure_p',
            'img_fileName' => 'feature1_vault.png',
            'img_alt' => 'cfn_complete_secure_alt_img',
            'box_shadow_class' => 'box-shadow-light-green',
            'is_mobile' => false,
        ],
        [
            'title' => 'cfn_accessible_tool_title',
            'text' => 'cfn_accessible_tool_p',
            'img_fileName' => 'feature2_vault.png',
            'img_alt' => 'cfn_accessible_tool_alt_img',
            'box_shadow_class' => 'box-shadow-light-green',
            'is_mobile' => true,
        ],
        [
            'title' => 'cfn_social_care_title',
            'text' => 'cfn_social_care_p',
            'img_fileName' => 'feature3_vault.png',
            'img_alt' => 'cfn_social_care_alt_img',
            'box_shadow_class' => 'box-shadow-light-green',
            'is_mobile' => false,
        ],
        [
            'title' => 'cfn_interface_social_workers_title',
            'text' => 'cfn_interface_social_workers_p',
            'gdpr_text' => 'gdpr_know_more',
            'img_fileName' => 'feature4_vault.png',
            'img_alt' => 'cfn_interface_social_workers_alt_img',
            'box_shadow_class' => 'box-shadow-light-blue',
            'is_mobile' => false,
        ],
    ];

    public const VAULT_IS_CONTENT = [
        [
            'icon_file_name' => 'icon_vault_is_safe.png',
            'icon_alt' => 'cfn_vault_is_safe_alt_img',
            'title' => 'cfn_vault_is_safe_title',
            'text' => 'cfn_vault_is_safe_p',
        ],
        [
            'icon_file_name' => 'icon_vault_exchange_info.png',
            'icon_alt' => 'cfn_vault_exchange_info_alt_img',
            'title' => 'cfn_vault_exchange_info_title',
            'text' => 'cfn_vault_exchange_info_p',
        ],
        [
            'icon_file_name' => 'icon_vault_easy_access.png',
            'icon_alt' => 'cfn_vault_easy_access_alt_img',
            'title' => 'cfn_vault_easy_access_title',
            'text' => 'cfn_vault_easy_access_p',
        ],
        [
            'icon_file_name' => 'logo_vault_like.png',
            'icon_alt' => 'cfn_vault_is_satisfying_alt_img',
            'title' => 'cfn_vault_is_satisfying_title',
            'text' => 'cfn_vault_is_satisfying_p',
            'annexe_name' => 'formation-cfn',
        ],
    ];

    public const RP_FEATURES_CONTENT = [
        [
            'title' => 'segur_digital_certification',
            'text' => 'engagement_ms3_ahi_referencing',
            'img_fileName' => 'logo_numeric_segur.png',
            'img_alt' => 'segur_alt_logo',
            'is_mobile' => false,
            'img_logo_text' => 'referencing_ms3_ah_corridor',
            'is_img_border' => true,
            'img_class' => 'object-fit-contain w-25',
        ],
        [
            'title' => 'rp_page_user_file_title',
            'text' => 'rp_page_user_file_p',
            'img_fileName' => 'feature1_rp.png',
            'img_alt' => 'rp_page_user_file_alt_img',
            'is_mobile' => false,
            'img_logo_text' => '',
            'is_img_border' => false,
            'img_class' => self::DEFAULT_IMG_CLASS,
        ],
        [
            'title' => 'rp_page_info_transmission_title',
            'text' => 'rp_page_info_transmission_p',
            'img_fileName' => 'feature2_rp.png',
            'img_alt' => 'rp_page_info_transmission_alt_img',
            'is_mobile' => true,
            'img_logo_text' => '',
            'is_img_border' => false,
            'img_class' => 'box-shadow-light-blue',
        ],
        [
            'title' => 'rp_page_housing_management_title',
            'text' => 'rp_page_housing_management_p',
            'img_fileName' => 'feature3_rp.png',
            'img_alt' => 'rp_page_housing_management_alt_img',
            'is_mobile' => false,
            'img_logo_text' => '',
            'is_img_border' => false,
            'img_class' => self::DEFAULT_IMG_CLASS,
        ],
        [
            'title' => 'rp_page_stats_automation_title',
            'text' => 'rp_page_stats_automation_p',
            'gdpr_text' => 'gdpr_know_more',
            'img_fileName' => 'feature4_rp.png',
            'img_alt' => 'rp_page_stats_automation_alt_img',
            'is_mobile' => false,
            'img_logo_text' => '',
            'is_img_border' => false,
            'img_class' => self::DEFAULT_IMG_CLASS,
        ],
    ];

    public const RP_IS_CONTENT = [
        [
            'icon_file_name' => 'icon_rp_simple.png',
            'icon_alt' => 'rp_is_simple_alt_img',
            'title' => 'rp_is_simple_title',
            'text' => 'rp_is_simple_p',
        ],
        [
            'icon_file_name' => 'icon_rp_specific.png',
            'icon_alt' => 'rp_is_specific_alt_img',
            'title' => 'rp_is_specific_title',
            'text' => 'rp_is_specific_p',
        ],
        [
            'icon_file_name' => 'icon_rp_adaptable.png',
            'icon_alt' => 'rp_is_adaptable_alt_img',
            'title' => 'rp_is_adaptable_title',
            'text' => 'rp_is_adaptable_p',
        ],
        [
            'icon_file_name' => 'logo_rp_like.png',
            'icon_alt' => 'rp_is_satisfying_alt_img',
            'title' => 'rp_is_satisfying_title',
            'text' => 'rp_is_satisfying_p',
            'annexe_name' => 'formation-rp',
        ],
    ];

    public const DIGITAL_LABS_FEATURES_CONTENT = [
        [
            'title' => 'digital_cares_improve_reintegration_pathways_title',
            'text' => 'digital_cares_improve_reintegration_pathways_text',
            'img_fileName' => 'digital_cares_workshop_1.png',
            'img_alt' => 'digital_cares_improve_reintegration_pathways_img_alt',
            'is_mobile' => false,
        ],
        [
            'title' => 'digital_cares_personalized_title',
            'text' => 'digital_cares_personalized_text',
            'img_fileName' => 'digital_cares_workshop_2.png',
            'img_alt' => 'digital_cares_personalized_img_alt',
            'is_mobile' => false,
        ],
        [
            'title' => 'digital_cares_participatory_content_title',
            'text' => 'digital_cares_participatory_content_text',
            'img_fileName' => 'digital_cares_workshop_3.png',
            'img_alt' => 'digital_cares_participatory_content_img_alt',
            'is_mobile' => false,
        ],
        [
            'title' => 'digital_cares_scalable_content_title',
            'text' => 'digital_cares_scalable_content_text',
            'img_fileName' => 'digital_cares_workshop_4.png',
            'img_alt' => 'digital_cares_scalable_content_img_alt',
            'is_mobile' => false,
        ],
        [
            'title' => 'digital_cares_qualiopi_content_title',
            'text' => 'digital_cares_qualiopi_content_text',
            'paragraphs' => ['digital_cares_qualiopi_content_text_1', 'digital_cares_qualiopi_content_text_2'],
            'img_fileName' => 'digital_cares_qualiopi.png',
            'img_alt' => 'digital_cares_qualiopi_content_img_alt',
            'is_mobile' => false,
            'annexe_name' => 'certificat-qualiopi',
        ],
    ];

    public const DIGITAL_LABS_IS_CONTENT = [
        [
            'icon_file_name' => 'logo_digital_cares_like.png',
            'icon_alt' => 'digital_cares_appreciated_training_img_alt',
            'title' => 'digital_cares_appreciated_training_title',
            'text' => 'digital_cares_appreciated_training_text',
        ],
        [
            'icon_file_name' => 'logo_digital_cares_student.png',
            'icon_alt' => 'digital_cares_acquire_skills_img_alt',
            'title' => 'digital_cares_acquire_skills_title',
            'text' => 'digital_cares_acquire_skills_text',
        ],
        [
            'icon_file_name' => 'logo_digital_cares_knowledge.png',
            'icon_alt' => 'digital_cares_knowledge_img_alt',
            'title' => 'digital_cares_knowledge_title',
            'text' => 'digital_cares_knowledge_text',
        ],
    ];

    public const PRO_LEARNING_FEATURES_CONTENT = [
        [
            'title' => 'pro_learning_no_prerequisites_title',
            'text' => 'pro_learning_no_prerequisites_text',
            'paragraphs' => ['pro_learning_no_prerequisites_text_1', 'pro_learning_no_prerequisites_text_2'],
            'img_fileName' => 'pro_learning_workshop_1.png',
            'img_alt' => 'pro_learning_no_prerequisites_img_alt',
            'is_mobile' => false,
        ],
        [
            'title' => 'pro_learning_modular_pathways_title',
            'text' => 'pro_learning_modular_pathways_text',
            'img_fileName' => 'pro_learning_workshop_2.png',
            'img_alt' => 'pro_learning_modular_pathways_img_alt',
            'is_mobile' => false,
        ],
        [
            'title' => 'pro_learning_short_formats_title',
            'text' => 'pro_learning_short_formats_text',
            'img_fileName' => 'pro_learning_workshop_3.png',
            'img_alt' => 'pro_learning_short_formats_img_alt',
            'is_mobile' => false,
        ],
        [
            'title' => 'pro_learning_custom_title',
            'text' => 'pro_learning_custom_text',
            'paragraphs' => ['pro_learning_custom_text_1', 'pro_learning_custom_text_2', 'pro_learning_custom_text_3', 'pro_learning_custom_text_4'],
            'is_mobile' => false,
        ],
    ];

    public const PRO_LEARNING_IS_CONTENT = [
        [
            'icon_file_name' => 'logo_pro_learning_like.png',
            'icon_alt' => 'pro_learning_satisfaction_rate_img_alt',
            'title' => 'pro_learning_satisfaction_rate_title',
            'text' => 'pro_learning_satisfaction_rate_text',
        ],
        [
            'icon_file_name' => 'logo_pro_learning_student.png',
            'icon_alt' => 'pro_learning_progress_rate_img_alt',
            'title' => 'pro_learning_progress_rate_title',
            'text' => 'pro_learning_progress_rate_text',
        ],
        [
            'icon_file_name' => 'logo_pro_learning_knowledge.png',
            'icon_alt' => 'pro_learning_reuse_rate_img_alt',
            'title' => 'pro_learning_reuse_rate_title',
            'text' => 'pro_learning_reuse_rate_text',
        ],
    ];

    public const PRO_LEARNING_TESTIMONIALS_CONTENT = [
        [
            'author' => 'pro_learning_testimonial_1_author',
            'content' => 'pro_learning_testimonial_1_content',
        ],
        [
            'author' => 'pro_learning_testimonial_2_author',
            'content' => 'pro_learning_testimonial_2_content',
        ],
        [
            'author' => 'pro_learning_testimonial_3_author',
            'content' => 'pro_learning_testimonial_3_content',
        ],
    ];
}
