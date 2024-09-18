
export default function demo (renderModule) {
	const i18n = {
		__: string => string,
		_n: (string, strings, count) => (count > 1 ? strings : string)
	};

	const FilterPropsOperators = window.airWPSyncRenderFilters.FilterPropsOperators;
	const defaulFiltersProps = {
		i18n,
		airtableFilterOptions: [
			{ id: 'kmKvd123', name: 'Name', type: 'string' },
			{ id: 'kmKvd124', name: 'Category', type: 'string' },
			{ id: 'kmKvd125', name: 'Age', type: 'number' },
			{ id: 'kmKvd126', name: 'Created time', type: 'date' },
			{ id: 'kmKvd127', name: 'Created by', type: 'user' },
			{ id: 'kmKvd128', name: 'Status', type: 'select', options: [
					{ value: 'Option 1', label: 'Option 1' },
					{ value: 'Option 2', label: 'Option 2' }
				] },
			{ id: 'kmKvd128multi', name: 'Multi select', type: 'multi_select', options: [
					{ value: 'Option 1', label: 'Option 1' },
					{ value: 'Option 2', label: 'Option 2' }
				] },
			{ id: 'kmKvd129', name: 'Link to another record', type: 'link_to_another_record' },
			{ id: 'kmKvd130', name: 'Attachment', type: 'attachment' },

		],
		fetchFn: (key, formData) => {
			return new Promise((resolve) => {
				setTimeout(function () {
					if ('airtable-search-users' === key) {
						const searchTerms = Array.from(formData.values());
						const users = [
							{id: 'userABC123', name: 'Stéphane Taurand', email: 'staurand@tsjm.fr'},
							{id: 'userABC124', name: 'Teresa Montgomery', email: 'teresa-montgomery@gmail.com'},
							{id: 'userABC125', name: 'Jeremy Lawson', email: 'lawson123@ghotmail.com'},
						];
						resolve({
							success: true, data: users.filter(user => {
								return searchTerms.reduce((carry, term) => {
									const termString = term.toString();
									return carry || user.name.indexOf(termString) > -1 || user.id === termString;
								}, false);
							})
						});
					} else if ('airtable-search-records' === key) {
						const searchTerms = Array.from(formData.values());
						const users = [
							{id: 'recordABC123', name: 'Record 1'},
							{id: 'recordABC124', name: 'Record 2'},
							{id: 'recordABC125', name: 'Record 3'},
						];
						resolve({
							success: true, data: users.filter(user => {
								return searchTerms.reduce((carry, term) => {
									const termString = term.toString();
									return carry || user.name.indexOf(termString) > -1 || user.id === termString;
								}, false);
							})
						});
					} else {
						resolve({ success: false, error: 'unknown key ' + key });
					}
				}, 1000)
			});

		},
		initFiltersValue: {
			conjunction: 'and',
			filters: [

				{ operator: FilterPropsOperators.Is, columnId: 'kmKvd127', columnName: 'Created by', value: 'userABC123' },
				{ operator: FilterPropsOperators.IsNot, columnId: 'kmKvd127', columnName: 'Created by', value: '' },
				{ operator: FilterPropsOperators.IsAnyOf, columnId: 'kmKvd127', columnName: 'Created by', value: ['userABC123', 'userABC124'] },
				{ operator: FilterPropsOperators.Is, columnId: 'kmKvd123', columnName: 'Name', value: 'Level 1' },
				{ operator: FilterPropsOperators.Is, columnId: 'kmKvd126', columnName: 'Created time', value: { mode: 'exactDate', input: '2024-04-01' } },
				{ operator: FilterPropsOperators.Filename, columnId: 'kmKvd130', columnName: 'Attachment', value: 'jpg' },
				{ operator: FilterPropsOperators.Is, columnId: 'kmKvd128', columnName: 'Status', value: 'Option 1' },
				{ operator: FilterPropsOperators.HasAnyOf, columnId: 'kmKvd128multi', columnName: 'Multi select', value: ['Option 1','Option 2'] },
				//{ operator: FilterPropsOperators.Filetype, columnId: 'kmKvd130', columnName: 'Attachment', value: 'image' },
				{
					conjunction: 'and',
					filters: [
						{ operator: FilterPropsOperators.Is, columnId: 'kmKvd123', columnName: 'Name', value: 'Level 2' },
						{
							conjunction: 'and',
							filters: [
								{ operator: FilterPropsOperators.Is, columnId: 'kmKvd123',columnName: 'Name', value: 'Level 3' },
							]
						}
					]
				}
			]
		}
	}
	renderModule({
		...defaulFiltersProps,
		id: 'airwpsync-filters',

	});

}
