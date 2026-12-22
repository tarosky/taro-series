const globals = require( 'globals' );
const wpPlugin = require( '@wordpress/eslint-plugin' );

module.exports = [
	{
		ignores: [ '**/build/**', '**/dist/**', '**/node_modules/**', '**/vendor/**' ],
	},
	...wpPlugin.configs[ 'recommended-with-formatting' ],
	{
		languageOptions: {
			globals: {
				...globals.browser,
				...globals.jquery,
				wp: 'readonly',
				jQuery: 'readonly',
			},
		},
		rules: {
			'no-alert': 'off',
			'prettier/prettier': 'off',
			'object-shorthand': 'off',
			'jsdoc/require-jsdoc': 'off',
			'jsdoc/no-undefined-types': 'off',
			'react/react-in-jsx-scope': 'off',
			'react/jsx-sort-props': 'off',
			'jsdoc/check-tag-names': 'off',
			'import/order': 'off',
			'no-prototype-builtins': 'off',
			'object-curly-newline': 'off',
			'object-property-newline': 'off',
			yoda: 'off',
			strict: 'off',
		},
	},
];
