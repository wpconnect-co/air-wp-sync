export default function demo (renderMetaboxMapping) {
	const i18n = { __: string => string };

	const defaultMappingOptions = {
		"post": {
			"options": [
				{
					"enabled": true,
					"allow_multiple": false,
					"value": "post::post_title",
					"label": "Title",
					"supported_sources": [
						"autoNumber",
						"barcode.type",
						"barcode.text",
						"count",
						"createdBy.id",
						"createdBy.email",
						"createdBy.name",
						"currency",
						"date",
						"dateTime",
						"duration",
						"email",
						"externalSyncSource",
						"lastModifiedBy.id",
						"lastModifiedBy.email",
						"lastModifiedBy.name",
						"lastModifiedTime",
						"multipleCollaborators.id",
						"multipleCollaborators.email",
						"multipleCollaborators.name",
						"multipleRecordLinks",
						"multipleSelects",
						"multilineText",
						"number",
						"percent",
						"phoneNumber",
						"rating",
						"richText",
						"rollup",
						"singleCollaborator.id",
						"singleCollaborator.email",
						"singleCollaborator.name",
						"singleLineText",
						"singleSelect",
						"url"
					]
				},
				{
					"enabled": true,
					"allow_multiple": false,
					"value": "post::post_content",
					"label": "Content",
					"supported_sources": [
						"autoNumber",
						"barcode.type",
						"barcode.text",
						"count",
						"createdBy.id",
						"createdBy.email",
						"createdBy.name",
						"currency",
						"date",
						"dateTime",
						"duration",
						"email",
						"externalSyncSource",
						"lastModifiedBy.id",
						"lastModifiedBy.email",
						"lastModifiedBy.name",
						"lastModifiedTime",
						"multipleCollaborators.id",
						"multipleCollaborators.email",
						"multipleCollaborators.name",
						"multipleRecordLinks",
						"multipleSelects",
						"multilineText",
						"number",
						"percent",
						"phoneNumber",
						"rating",
						"richText",
						"rollup",
						"singleCollaborator.id",
						"singleCollaborator.email",
						"singleCollaborator.name",
						"singleLineText",
						"singleSelect",
						"url"
					]
				},
				{
					"enabled": true,
					"allow_multiple": false,
					"value": "post::post_excerpt",
					"label": "Excerpt",
					"supported_sources": [
						"autoNumber",
						"barcode.type",
						"barcode.text",
						"count",
						"createdBy.id",
						"createdBy.email",
						"createdBy.name",
						"currency",
						"date",
						"dateTime",
						"duration",
						"email",
						"externalSyncSource",
						"lastModifiedBy.id",
						"lastModifiedBy.email",
						"lastModifiedBy.name",
						"lastModifiedTime",
						"multipleCollaborators.id",
						"multipleCollaborators.email",
						"multipleCollaborators.name",
						"multipleRecordLinks",
						"multipleSelects",
						"multilineText",
						"number",
						"percent",
						"phoneNumber",
						"rating",
						"richText",
						"rollup",
						"singleCollaborator.id",
						"singleCollaborator.email",
						"singleCollaborator.name",
						"singleLineText",
						"singleSelect",
						"url"
					]
				},
				{
					"enabled": true,
					"allow_multiple": false,
					"value": "post::post_name",
					"label": "Slug",
					"supported_sources": [
						"autoNumber",
						"barcode.type",
						"barcode.text",
						"count",
						"createdBy.id",
						"createdBy.email",
						"createdBy.name",
						"currency",
						"date",
						"dateTime",
						"duration",
						"email",
						"externalSyncSource",
						"lastModifiedBy.id",
						"lastModifiedBy.email",
						"lastModifiedBy.name",
						"lastModifiedTime",
						"multipleCollaborators.id",
						"multipleCollaborators.email",
						"multipleCollaborators.name",
						"multipleRecordLinks",
						"multipleSelects",
						"multilineText",
						"number",
						"percent",
						"phoneNumber",
						"rating",
						"richText",
						"rollup",
						"singleCollaborator.id",
						"singleCollaborator.email",
						"singleCollaborator.name",
						"singleLineText",
						"singleSelect",
						"url"
					]
				},
				{
					"enabled": true,
					"allow_multiple": false,
					"value": "post::post_date",
					"label": "Publication Date",
					"supported_sources": [
						"date",
						"dateTime",
						"lastModifiedTime"
					]
				},
				{
					"enabled": true,
					"allow_multiple": false,
					"value": "meta::_thumbnail_id",
					"label": "Featured Image",
					"supported_sources": [
						"multipleAttachments"
					]
				},
				{
					"enabled": false,
					"allow_multiple": true,
					"value": "meta::custom_field",
					"label": "Custom Field... (Pro Version)",
					"supported_sources": [
						"autoNumber",
						"barcode.type",
						"barcode.text",
						"checkbox",
						"count",
						"createdBy.id",
						"createdBy.email",
						"createdBy.name",
						"currency",
						"date",
						"dateTime",
						"duration",
						"email",
						"externalSyncSource",
						"lastModifiedBy.id",
						"lastModifiedBy.email",
						"lastModifiedBy.name",
						"lastModifiedTime",
						"multipleAttachments",
						"multipleCollaborators.id",
						"multipleCollaborators.email",
						"multipleCollaborators.name",
						"multipleRecordLinks",
						"multipleSelects",
						"multilineText",
						"number",
						"percent",
						"phoneNumber",
						"rating",
						"richText",
						"rollup",
						"singleCollaborator.id",
						"singleCollaborator.email",
						"singleCollaborator.name",
						"singleLineText",
						"singleSelect",
						"url"
					]
				}
			],
			"label": "Post"
		},
		"taxonomy": {
			"options": [
				{
					"enabled": true,
					"allow_multiple": false,
					"value": "taxonomy::category",
					"label": "Category (category)",
					"supported_sources": [
						"autoNumber",
						"barcode.type",
						"barcode.text",
						"count",
						"createdBy.id",
						"createdBy.email",
						"createdBy.name",
						"number",
						"currency",
						"date",
						"dateTime",
						"duration",
						"email",
						"externalSyncSource",
						"lastModifiedBy.id",
						"lastModifiedBy.email",
						"lastModifiedBy.name",
						"lastModifiedTime",
						"multipleCollaborators.id",
						"multipleCollaborators.email",
						"multipleCollaborators.name",
						"multipleRecordLinks",
						"multipleSelects",
						"multilineText",
						"percent",
						"phoneNumber",
						"rating",
						"richText",
						"rollup",
						"singleCollaborator.id",
						"singleCollaborator.email",
						"singleCollaborator.name",
						"singleLineText",
						"singleSelect",
						"url"
					]
				},
				{
					"enabled": true,
					"allow_multiple": false,
					"value": "taxonomy::post_tag",
					"label": "Tag (post_tag)",
					"supported_sources": [
						"autoNumber",
						"barcode.type",
						"barcode.text",
						"count",
						"createdBy.id",
						"createdBy.email",
						"createdBy.name",
						"number",
						"currency",
						"date",
						"dateTime",
						"duration",
						"email",
						"externalSyncSource",
						"lastModifiedBy.id",
						"lastModifiedBy.email",
						"lastModifiedBy.name",
						"lastModifiedTime",
						"multipleCollaborators.id",
						"multipleCollaborators.email",
						"multipleCollaborators.name",
						"multipleRecordLinks",
						"multipleSelects",
						"multilineText",
						"percent",
						"phoneNumber",
						"rating",
						"richText",
						"rollup",
						"singleCollaborator.id",
						"singleCollaborator.email",
						"singleCollaborator.name",
						"singleLineText",
						"singleSelect",
						"url"
					]
				}
			],
			"label": "Taxonomies"
		}
	};
	const featuresByPostType = {
		"post": {
			"post": ["post_name", "post_date", "post_title", "post_content", "post_excerpt"],
			"meta": ["custom_field", "_thumbnail_id"],
			"taxonomy": ["category", "post_tag", "post_format"],
		},
		"page": {
			"post": ["post_name", "post_date", "post_title", "post_content"],
			"meta": ["custom_field", "_thumbnail_id"],
			"taxonomy": [],
		},
		"custom": {
			"post": ["post_name", "post_date", "post_title", "post_excerpt", "post_content"],
			"meta": ["_thumbnail_id", "custom_field"]
		}
	};
	const fields = [
		{
			"type": "singleLineText",
			"id": "fldQF3hyuRnmpUP8Z",
			"name": "Name"
		},
		{
			"type": "singleSelect",
			"options": {
				"choices": [
					{
						"id": "selYAX4QcsdofqFkk",
						"name": "Option 1",
						"color": "blueLight2"
					},
					{
						"id": "selIXK45b78QHBBBb",
						"name": "Option 2",
						"color": "blueLight2"
					},
					{
						"id": "sel55nXR2YdC3Zyjo",
						"name": "Option 3",
						"color": "blueLight2"
					}
				]
			},
			"id": "fldPvWJnCYd0KLMUj",
			"name": "Option"
		},
		{
			"type": "multipleSelects",
			"options": {
				"choices": [
					{
						"id": "selMSgRncwSfmyA1l",
						"name": "Choix 1",
						"color": "blueLight2"
					},
					{
						"id": "seludxUim0eST7OL7",
						"name": "Choix 2",
						"color": "blueLight2"
					},
					{
						"id": "selRPF6yw2FZC7Sna",
						"name": "Choix 3",
						"color": "cyanLight2"
					}
				]
			},
			"id": "fldIDnUVBvGY4EIKP",
			"name": "Choix"
		},
		{
			"type": "multilineText",
			"id": "fldbEUpNqCOrqi0i4",
			"name": "Provenance"
		},
		{
			"type": "email",
			"id": "fldPdv2JkfnE3hRt4",
			"name": "Email"
		},
		{
			"type": "multipleAttachments",
			"options": {
				"isReversed": false
			},
			"id": "fldtd7SkyXa8n34tv",
			"name": "Attachments"
		},
		{
			"type": "checkbox",
			"options": {
				"icon": "check",
				"color": "greenBright"
			},
			"id": "fldParyj7anukZnVs",
			"name": "Done"
		},
		{
			"type": "url",
			"id": "fldCEWyxPy9FA5ZiN",
			"name": "URL"
		},
		{
			"type": "date",
			"options": {
				"dateFormat": {
					"name": "european",
					"format": "D/M/YYYY"
				}
			},
			"id": "fldqMqxErVK0reWfn",
			"name": "Date"
		},
		{
			"type": "rating",
			"options": {
				"icon": "star",
				"max": 5,
				"color": "yellowBright"
			},
			"id": "fld3Sdmy6zwbcIdHD",
			"name": "Rating"
		},
		{
			"type": "singleCollaborator.id",
			"id": "fldXSD5IiLvtP4IB6.id",
			"name": "Collaborator (ID)"
		},
		{
			"type": "singleCollaborator.email",
			"id": "fldXSD5IiLvtP4IB6.email",
			"name": "Collaborator (Email)"
		},
		{
			"type": "singleCollaborator.name",
			"id": "fldXSD5IiLvtP4IB6.name",
			"name": "Collaborator (Name)"
		},
		{
			"type": "currency",
			"options": {
				"precision": 3,
				"symbol": "$"
			},
			"id": "fldPIMdD8BKzQLpTZ",
			"name": "Value"
		},
		{
			"type": "number",
			"options": {
				"precision": 0
			},
			"id": "fldOLW4TdBSHQA9ke",
			"name": "Number"
		},
		{
			"type": "phoneNumber",
			"id": "fldp0jU5WJKvwdLHH",
			"name": "Phone"
		},
		{
			"type": "percent",
			"options": {
				"precision": 0
			},
			"id": "fldx0zD1yBBtgTb0o",
			"name": "Percent"
		},
		{
			"type": "duration",
			"options": {
				"durationFormat": "h:mm"
			},
			"id": "fldpLX5MhEX3dDfO0",
			"name": "Duration"
		},
		{
			"type": "dateTime",
			"options": {
				"dateFormat": {
					"name": "us",
					"format": "M/D/YYYY"
				},
				"timeFormat": {
					"name": "12hour",
					"format": "h:mma"
				},
				"timeZone": "client"
			},
			"id": "fldldvqYmaVwfIqCJ",
			"name": "Date 2"
		},
		{
			"type": "duration",
			"options": {
				"durationFormat": "h:mm:ss"
			},
			"id": "fldhtHhc8NWk4Q1Ew",
			"name": "Duration 2"
		}
	];
	renderMetaboxMapping({
		id: 'airwpsync-metabox-mapping',
		mappingInit: [
			{
				"airtable": "fldQF3hyuRnmpUP8Z",
				"wordpress": "post::post_title",
				"options": {}
			},
			{
				"airtable": "fldPvWJnCYd0KLMUj",
				"wordpress": "meta::custom_field",
				"options": {}
			}
		],
		i18n,
		fields,
		defaultMappingOptions,
		featuresByPostType,
		config: {
			post_type: 'post',
			post_type_slug: '',
		}
	})
};
