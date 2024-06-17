<?php

$contact_form_text = [
  [
    "text" => "Имя",
    "id" => "contactsFieldName",
    "placeholder" => "Имя",
    "type" => "text",
    "errors" => [
      "general_required" => "Обязательное поле",
      "name_length" => "Имя не может быть таким длинным"
    ],
  ],
  [
    "text" => "E-mail",
    "id" => "contactsFieldEmail",
    "placeholder" => "E-mail",
    "type" => "text",
    "errors" => [
      "general_required" => "Обязательное поле",
      "email_length" => "E-mail не может быть таким длинным",
      "email_validate" => "Некорректный формат e-mail"
    ],
  ],
  [
    "text" => "Телефон",
    "id" => "contactsFieldPhone",
    "placeholder" => "Номер телефона",
    "type" => "text",
    "errors" => [
      "general_required" => "Обязательное поле",
      "phone_validate" => "Некорректный формат номера телефона"
    ],
  ],
  [
    "text" => "Telegram",
    "id" => "contactsFieldTelegram",
    "placeholder" => "Telegram username",
    "type" => "text",
    "errors" => [
      "general_required" => "Обязательное поле",
      "telegram_length" => "Telegram не может быть таким длинным",
      "telegram_starts_with_at" => "Telegram должен начинаться с символа @",
      "telegram_validate" => "Некорректный формат Telegram"
    ],
  ],
  [
    "text" => "Сопроводительное письмо",
    "id" => "contactsFieldMessage",
    "placeholder" => "Сопроводительное письмо",
    "type" => "text",
    "errors" => [
      "general_required" => "Обязательное поле",
      "message_length" => "Сообщение не может быть таким длинным",
    ],
  ],
  [
    "text" => "Даю согласие на обработку моих персональных данных",
    "id" => "contactsFieldConset",
    "placeholder" => "",
    "type" => "checkbox",
    "errors" => [
      "conset_validate" => "Обязательное поле",
    ],
  ]
];

$contacts_texts = [
    [
        "name" => "Email",
        "is_ref" => true,
        "ref" => "mailto:poufafretreupo-5884@yopmail.com",
        "value" => "poufafretreupo-5884@yopmail.com",
        "svg" => ""
    ],
    [
        "name" => "Телефон",
        "is_ref" => true,
        "ref" => "tel:+97147809538",
        "value" => "+9 (714) 780-95-38",
        "svg" => ""
    ],
    [
        "name" => "Адрес",
        "is_ref" => false,
        "ref" => "",
        "value" => "Abu Dhabi, Po Box 47378 ",
        "svg" => ""
    ],   
]