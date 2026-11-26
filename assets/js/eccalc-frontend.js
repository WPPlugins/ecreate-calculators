/**
 * Front-end runtime for Ecreate Calculators.
 *
 * Every calculator on the page is set up on its own, reads its own settings
 * from its data-eccalc attribute and never touches another instance.
 *
 * The formulas in MATHS mirror includes/class-eccalc-maths.php exactly, so the
 * first render and every later update agree. **Change both together.**
 */
( function () {
	'use strict';

	var CM_PER_INCH = 2.54;
	var KG_PER_LB = 0.45359237;

	var FORMATS = {
		international: { group: ',', decimal: '.', style: 'thousand' },
		indian: { group: ',', decimal: '.', style: 'indian' },
		european: { group: '.', decimal: ',', style: 'thousand' },
		space: { group: ' ', decimal: ',', style: 'thousand' }
	};

	/**
	 * Base ten logarithm, for browsers without Math.log10.
	 */
	function log10( value ) {
		return Math.log10 ? Math.log10( value ) : Math.log( value ) / Math.LN10;
	}

	/**
	 * Group the whole part of a number.
	 */
	function group( digits, format ) {
		if ( 'indian' === format.style && digits.length > 3 ) {
			var last = digits.slice( -3 );
			var rest = digits.slice( 0, -3 );
			return rest.replace( /\B(?=(\d{2})+(?!\d))/g, format.group ) + format.group + last;
		}
		return digits.replace( /\B(?=(\d{3})+(?!\d))/g, format.group );
	}

	/**
	 * Format a plain number.
	 */
	function formatNumber( value, settings, decimals ) {
		var format = FORMATS[ settings.numberFormat ] || FORMATS.international;
		var places = 'undefined' === typeof decimals ? settings.decimals : decimals;

		if ( ! isFinite( value ) ) {
			value = 0;
		}

		var negative = value < 0;
		var parts = Math.abs( value ).toFixed( places ).split( '.' );
		var out = group( parts[ 0 ], format );

		if ( parts[ 1 ] ) {
			out += format.decimal + parts[ 1 ];
		}

		return ( negative ? '-' : '' ) + out;
	}

	/**
	 * A short form of a number for the labels under a slider, matching
	 * Eccalc_Format::compact_number() in PHP.
	 */
	function compactNumber( value, settings ) {
		var sizes = [ [ 1000000000, 'B' ], [ 1000000, 'M' ], [ 1000, 'K' ] ];
		var i;

		for ( i = 0; i < sizes.length; i++ ) {
			if ( Math.abs( value ) >= sizes[ i ][ 0 ] ) {
				var short = value / sizes[ i ][ 0 ];
				var places = Math.abs( short - Math.round( short ) ) > 0.05 ? 1 : 0;
				return formatNumber( short, settings, places ) + sizes[ i ][ 1 ];
			}
		}

		return formatNumber( value, settings, 0 );
	}

	/**
	 * Format a money amount with the chosen symbol and placement.
	 */
	function formatMoney( value, settings ) {
		var number = formatNumber( value, settings );
		var symbol = settings.currencySymbol || '';

		if ( ! symbol ) {
			return number;
		}

		// A word like EUR needs a space; a symbol like $ does not.
		var space = symbol.length > 1 ? ' ' : '';

		return 'after' === settings.currencyPlace ? number + ' ' + symbol : symbol + space + number;
	}

	/**
	 * Format a value the way its calculator asks for. Mirrors
	 * Eccalc_Format::value() in PHP.
	 */
	function formatValue( value, format, settings, units, decimals ) {
		var given = ( decimals === 0 || decimals ) ? decimals : null;

		switch ( format ) {
			case 'money':
				return formatMoney( value, null === given ? settings : Object.assign( {}, settings, { decimals: given } ) );
			case 'percent':
				return formatNumber( value, settings, null === given ? Math.max( 1, settings.decimals ) : given ) + '%';
			case 'number':
				return formatNumber( value, settings, null === given ? undefined : given );
			case 'weight':
				var unit = ( settings.weightUnits || {} )[ units ] || '';
				return formatNumber( value, settings, 1 ) + ' ' + unit;
			case 'years':
				return ( settings.yearsLong || '%s years' ).replace( '%s', formatNumber( value, settings ) );
			case 'text':
			default:
				return String( value );
		}
	}

	/**
	 * A length in centimetres and a weight in kilograms, whatever was typed.
	 */
	function toCm( value, units ) {
		return 'imperial' === units ? value * CM_PER_INCH : value;
	}

	function toKg( value, units ) {
		return 'imperial' === units ? value * KG_PER_LB : value;
	}

	/**
	 * The monthly payment on a loan, the standard amortisation formula.
	 */
	function payment( principal, rate, months ) {
		months = Math.max( 1, months );
		var monthlyRate = rate / 100 / 12;

		if ( monthlyRate <= 0 ) {
			return principal / months;
		}

		var growth = Math.pow( 1 + monthlyRate, months );
		return ( principal * monthlyRate * growth ) / ( growth - 1 );
	}

	/**
	 * The formulas, one per calculator id. Each returns the headline result,
	 * the breakdown rows and the chart slices.
	 */
	var MATHS = {

		loan: function ( v ) {
			var principal = Math.max( 0, v.amount );
			var months = Math.max( 1, Math.round( v.years * 12 ) );
			var pay = payment( principal, v.rate, months );
			var total = pay * months;
			var interest = Math.max( 0, total - principal );

			return {
				result: pay,
				rows: { principal: principal, interest: interest, total: total },
				chart: { principal: principal, interest: interest }
			};
		},

		mortgage: function ( v ) {
			var price = Math.max( 0, v.price );
			var deposit = price * Math.min( 100, Math.max( 0, v.deposit ) ) / 100;
			var loan = Math.max( 0, price - deposit );
			var months = Math.max( 1, Math.round( v.years * 12 ) );
			var pay = payment( loan, v.rate, months );
			var interest = Math.max( 0, ( pay * months ) - loan );
			var extras = ( Math.max( 0, v.tax ) + Math.max( 0, v.insurance ) ) / 12;

			return {
				result: pay + extras,
				rows: { loan: loan, payment: pay, extras: extras, interest: interest },
				chart: { payment: pay, extras: extras }
			};
		},

		savings: function ( v ) {
			var initial = Math.max( 0, v.initial );
			var monthly = Math.max( 0, v.monthly );
			var months = Math.max( 1, Math.round( v.years * 12 ) );
			var frequency = Math.max( 1, parseFloat( v.frequency ) );
			var rate = v.rate / 100;
			var monthlyRate = rate > 0 ? Math.pow( 1 + ( rate / frequency ), frequency / 12 ) - 1 : 0;
			var balance = initial;
			var month;

			for ( month = 0; month < months; month++ ) {
				balance = ( balance * ( 1 + monthlyRate ) ) + monthly;
			}

			var paid = initial + ( monthly * months );
			var interest = Math.max( 0, balance - paid );

			return {
				result: balance,
				rows: { paid: paid, interest: interest, total: balance },
				chart: { paid: paid, interest: interest }
			};
		},

		retirement: function ( v ) {
			var years = Math.max( 0, v.retire_age - v.age );
			var months = Math.round( years * 12 );
			var savings = Math.max( 0, v.savings );
			var monthly = Math.max( 0, v.monthly );
			var rate = v.rate / 100 / 12;
			var balance = savings;
			var month;

			for ( month = 0; month < months; month++ ) {
				balance = ( balance * ( 1 + rate ) ) + monthly;
			}

			var paid = savings + ( monthly * months );
			var growth = Math.max( 0, balance - paid );
			var span = Math.max( 1, v.spending );

			return {
				result: balance,
				rows: { paid: paid, growth: growth, income: balance / span, saving_years: years },
				chart: { paid: paid, growth: growth }
			};
		},

		roi: function ( v ) {
			var invested = Math.max( 0.01, v.invested );
			var returned = Math.max( 0, v.returned );
			var years = Math.max( 1, v.years );
			var gain = returned - invested;
			var roi = ( gain / invested ) * 100;
			var annualised = returned > 0 ? ( Math.pow( returned / invested, 1 / years ) - 1 ) * 100 : -100;

			return {
				result: roi,
				rows: { gain: gain, annualised: annualised, multiple: returned / invested },
				chart: { invested: invested, gain: Math.max( 0, gain ) }
			};
		},

		margin: function ( v ) {
			var cost = Math.max( 0, v.cost );
			var price = Math.max( 0, v.price );
			var profit = price - cost;

			return {
				result: price > 0 ? ( profit / price ) * 100 : 0,
				rows: {
					profit: profit,
					markup: cost > 0 ? ( profit / cost ) * 100 : 0,
					cost: cost
				},
				chart: { cost: cost, profit: Math.max( 0, profit ) }
			};
		},

		freelance: function ( v ) {
			var income = Math.max( 0, v.income );
			var expenses = Math.max( 0, v.expenses );
			var billable = Math.max( 1, v.hours * v.weeks );
			var needed = income + expenses;
			var rate = needed / billable;

			return {
				result: rate,
				rows: { needed: needed, billable: billable, day: rate * 8 },
				chart: { income: income, expenses: expenses }
			};
		},

		tip: function ( v ) {
			var bill = Math.max( 0, v.bill );
			var tip = bill * Math.max( 0, v.tip ) / 100;
			var people = Math.max( 1, Math.round( v.people ) );
			var total = bill + tip;

			return {
				result: total / people,
				rows: { tip: tip, total: total, bill: bill },
				chart: { bill: bill, tip: tip }
			};
		},

		bmi: function ( v, units, settings ) {
			var cm = Math.max( 1, toCm( v.height, units ) );
			var kg = Math.max( 0, toKg( v.weight, units ) );
			var metres = cm / 100;
			var bmi = kg / ( metres * metres );
			var words = settings.words || {};
			var category;

			if ( bmi < 18.5 ) {
				category = words.under;
			} else if ( bmi < 25 ) {
				category = words.healthy;
			} else if ( bmi < 30 ) {
				category = words.over;
			} else {
				category = words.obese;
			}

			var low = 18.5 * metres * metres;
			var high = 24.9 * metres * metres;
			var unit = ( settings.weightUnits || {} )[ units ] || '';

			if ( 'imperial' === units ) {
				low = low / KG_PER_LB;
				high = high / KG_PER_LB;
			}

			return {
				result: bmi,
				rows: {
					category: category,
					healthy: ( words.range || '%1$s to %2$s %3$s' )
						.replace( '%1$s', Math.round( low * 10 ) / 10 )
						.replace( '%2$s', Math.round( high * 10 ) / 10 )
						.replace( '%3$s', unit )
				},
				chart: {}
			};
		},

		calories: function ( v, units ) {
			var cm = Math.max( 1, toCm( v.height, units ) );
			var kg = Math.max( 0, toKg( v.weight, units ) );
			var age = Math.max( 1, v.age );
			var activity = Math.max( 1, parseFloat( v.activity ) );
			var bmr = ( 10 * kg ) + ( 6.25 * cm ) - ( 5 * age );

			bmr = 'male' === v.sex ? bmr + 5 : bmr - 161;

			var maintain = bmr * activity;

			return {
				result: maintain,
				rows: { bmr: bmr, lose: Math.max( 0, maintain - 500 ), gain: maintain + 500 },
				chart: {}
			};
		},

		bodyfat: function ( v, units, settings ) {
			var height = Math.max( 1, toCm( v.height, units ) );
			var neck = Math.max( 1, toCm( v.neck, units ) );
			var waist = Math.max( 1, toCm( v.waist, units ) );
			var hip = Math.max( 1, toCm( v.hip || 0, units ) );
			var weight = Math.max( 0, v.weight );
			var male = 'male' === v.sex;
			var bottom;

			if ( male ) {
				bottom = 1.0324 - ( 0.19077 * log10( Math.max( 1, waist - neck ) ) ) + ( 0.15456 * log10( height ) );
			} else {
				bottom = 1.29579 - ( 0.35004 * log10( Math.max( 1, waist + hip - neck ) ) ) + ( 0.22100 * log10( height ) );
			}

			var percent = Math.min( 75, Math.max( 2, ( 495 / bottom ) - 450 ) );
			var words = settings.words || {};
			var bands = male
				? [ [ 6, words.essential ], [ 14, words.athletic ], [ 18, words.fit ], [ 25, words.average ] ]
				: [ [ 14, words.essential ], [ 21, words.athletic ], [ 25, words.fit ], [ 32, words.average ] ];
			var category = words.high;
			var i;

			for ( i = 0; i < bands.length; i++ ) {
				if ( percent < bands[ i ][ 0 ] ) {
					category = bands[ i ][ 1 ];
					break;
				}
			}

			var fat = weight * percent / 100;

			return {
				result: percent,
				rows: { category: category, fat: fat, lean: Math.max( 0, weight - fat ) },
				chart: { fat: fat, lean: Math.max( 0, weight - fat ) }
			};
		}
	};

	/**
	 * Move the donut slices. The chart is drawn by PHP as an SVG, so there is
	 * nothing to paint here: each slice is a circle with a dash pattern.
	 */
	function drawChart( slices, values ) {
		var total = values.reduce( function ( sum, value ) {
			return sum + Math.max( 0, value );
		}, 0 );
		var used = 0;

		Array.prototype.forEach.call( slices, function ( slice, index ) {
			var length = total > 0 ? ( Math.max( 0, values[ index ] ) / total ) * 100 : 0;
			slice.setAttribute( 'stroke-dasharray', length + ' ' + ( 100 - length ) );
			slice.setAttribute( 'stroke-dashoffset', 25 - used );
			used += length;
		} );
	}

	/**
	 * Set up one calculator.
	 */
	function setup( element ) {
		if ( element.getAttribute( 'data-eccalc-ready' ) ) {
			return;
		}

		var config;
		try {
			config = JSON.parse( element.getAttribute( 'data-eccalc' ) || '{}' );
		} catch ( error ) {
			return;
		}

		var maths = MATHS[ config.id ];
		if ( ! maths ) {
			return;
		}

		element.setAttribute( 'data-eccalc-ready', '1' );

		var settings = config.settings || {};
		var values = config.values || {};
		var units = config.units || 'metric';
		var resultNode = element.querySelector( '[data-result]' );
		var slices = element.querySelectorAll( '[data-slice]' );
		var currency = element.querySelector( '[data-currency]' );

		/**
		 * Keep a value inside its field's range.
		 */
		function clamp( field, value ) {
			var rules = config.fields[ field ] || {};

			if ( isNaN( value ) ) {
				value = values[ field ];
			}
			if ( 'undefined' !== typeof rules.min ) {
				value = Math.max( parseFloat( rules.min ), value );
			}
			if ( 'undefined' !== typeof rules.max ) {
				value = Math.min( parseFloat( rules.max ), value );
			}

			return value;
		}

		/**
		 * Show or hide the fields that depend on another answer, such as the
		 * hip measurement.
		 */
		function applyConditions() {
			Object.keys( config.fields ).forEach( function ( field ) {
				var rules = config.fields[ field ].showIf;

				if ( ! rules ) {
					return;
				}

				var show = Object.keys( rules ).every( function ( other ) {
					return String( values[ other ] ) === String( rules[ other ] );
				} );
				var node = element.querySelector( '[data-field="' + field + '"]' );

				if ( node ) {
					node.hidden = ! show;
				}
			} );
		}

		/**
		 * Redraw the small labels at the ends of the sliders.
		 */
		function refreshScales() {
			Array.prototype.forEach.call( element.querySelectorAll( '[data-scale]' ), function ( node ) {
				var value = parseFloat( node.getAttribute( 'data-scale-value' ) );
				var type = node.getAttribute( 'data-scale-type' );
				var text = compactNumber( value, settings );

				if ( 'percent' === type ) {
					text += '%';
				} else if ( 'years' === type ) {
					text += ' ' + ( settings.yearsShort || 'Yr' );
				}

				node.textContent = text;
			} );
		}

		/**
		 * Work everything out again and put the figures on screen.
		 */
		function update() {
			var output = maths( values, units, settings );

			if ( resultNode ) {
				resultNode.textContent = formatValue( output.result, config.result.format, settings, units, config.result.decimals );
			}

			Object.keys( config.rows || {} ).forEach( function ( row ) {
				var node = element.querySelector( '[data-row="' + row + '"]' );
				if ( node ) {
					node.textContent = formatValue( output.rows[ row ], config.rows[ row ].format, settings, units, config.rows[ row ].decimals );
				}
			} );

			if ( slices.length ) {
				drawChart(
					slices,
					( config.chart || [] ).map( function ( key ) {
						return output.chart[ key ];
					} )
				);
			}
		}

		/**
		 * One field changed.
		 */
		function change( field, raw, source ) {
			var rules = config.fields[ field ] || {};
			var value;

			if ( 'select' === rules.type ) {
				value = raw;
			} else {
				value = clamp( field, parseFloat( raw ) );
			}

			values[ field ] = value;

			Array.prototype.forEach.call(
				element.querySelectorAll( '[data-input="' + field + '"], [data-range="' + field + '"]' ),
				function ( node ) {
					if ( node !== source ) {
						node.value = value;
					}
				}
			);

			applyConditions();
			update();
		}

		/**
		 * Switch the whole calculator to another currency: its symbol, where
		 * that symbol sits and how its numbers are grouped.
		 */
		function setCurrency( code ) {
			var list = settings.currencies || {};
			var picked = list[ code ];

			if ( ! picked ) {
				return;
			}

			settings.currencySymbol = picked.symbol;
			settings.currencyPlace = picked.place;
			settings.numberFormat = picked.format;

			Array.prototype.forEach.call( element.querySelectorAll( '[data-symbol]' ), function ( node ) {
				var affix = node.getAttribute( 'data-affix' );

				node.textContent = picked.symbol;

				// Only the affix on the side this currency uses is shown.
				if ( affix ) {
					node.hidden = affix !== picked.place;
				}
			} );

			refreshScales();
			update();
		}

		/**
		 * Switch between metric and imperial: every measurement is converted,
		 * and its range, step and unit label change with it.
		 */
		function setUnits( next ) {
			if ( next === units ) {
				return;
			}

			Object.keys( config.fields ).forEach( function ( field ) {
				var rules = config.fields[ field ];

				if ( ! rules.units || ! rules.units[ next ] ) {
					return;
				}

				var to = rules.units[ next ];
				var converted = values[ field ];

				if ( 'length' === rules.type ) {
					converted = 'imperial' === next ? values[ field ] / CM_PER_INCH : values[ field ] * CM_PER_INCH;
				} else if ( 'mass' === rules.type ) {
					converted = 'imperial' === next ? values[ field ] / KG_PER_LB : values[ field ] * KG_PER_LB;
				}

				// Round to the step the new unit uses, then keep it in range.
				var step = parseFloat( to.step ) || 1;
				converted = Math.round( converted / step ) * step;
				converted = Math.min( parseFloat( to.max ), Math.max( parseFloat( to.min ), converted ) );
				converted = Math.round( converted * 100 ) / 100;

				values[ field ] = converted;
				rules.min = to.min;
				rules.max = to.max;
				rules.step = to.step;

				Array.prototype.forEach.call(
					element.querySelectorAll( '[data-input="' + field + '"], [data-range="' + field + '"]' ),
					function ( node ) {
						node.min = to.min;
						node.max = to.max;
						node.step = to.step;
						node.value = converted;
					}
				);

				var box = element.querySelector( '[data-field="' + field + '"]' );

				if ( box ) {
					var hint = box.querySelector( '[data-unit-hint]' );
					var suffix = box.querySelector( '[data-suffix]' );
					var min = box.querySelector( '[data-scale="min"]' );
					var max = box.querySelector( '[data-scale="max"]' );

					if ( hint ) {
						hint.textContent = to.unit;
					}
					if ( suffix ) {
						suffix.textContent = to.unit;
					}
					if ( min ) {
						min.setAttribute( 'data-scale-value', to.min );
					}
					if ( max ) {
						max.setAttribute( 'data-scale-value', to.max );
					}
				}
			} );

			units = next;

			Array.prototype.forEach.call( element.querySelectorAll( '[data-units]' ), function ( button ) {
				button.classList.toggle( 'is-on', button.getAttribute( 'data-units' ) === next );
			} );

			refreshScales();
			update();
		}

		Array.prototype.forEach.call( element.querySelectorAll( '[data-input]' ), function ( input ) {
			var field = input.getAttribute( 'data-input' );
			var listened = 'SELECT' === input.tagName ? 'change' : 'input';

			input.addEventListener( listened, function () {
				change( field, input.value, input );
			} );

			if ( 'SELECT' !== input.tagName ) {
				input.addEventListener( 'blur', function () {
					input.value = values[ field ];
				} );
			}
		} );

		Array.prototype.forEach.call( element.querySelectorAll( '[data-range]' ), function ( range ) {
			range.addEventListener( 'input', function () {
				change( range.getAttribute( 'data-range' ), range.value, range );
			} );
		} );

		if ( currency ) {
			currency.addEventListener( 'change', function () {
				setCurrency( currency.value );
			} );
		}

		Array.prototype.forEach.call( element.querySelectorAll( '[data-units]' ), function ( button ) {
			button.addEventListener( 'click', function () {
				setUnits( button.getAttribute( 'data-units' ) );
			} );
		} );

		applyConditions();
		update();
	}

	/**
	 * Set up everything on the page, including anything added later by a page
	 * builder, a popup or an AJAX load.
	 */
	function setupAll( root ) {
		var scope = root && root.querySelectorAll ? root : document;
		Array.prototype.forEach.call( scope.querySelectorAll( '.eccalc[data-eccalc]' ), setup );
	}

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', function () {
			setupAll( document );
		} );
	} else {
		setupAll( document );
	}

	if ( window.MutationObserver ) {
		new window.MutationObserver( function () {
			setupAll( document );
		} ).observe( document.documentElement, { childList: true, subtree: true } );
	}

	window.eccalcSetup = setupAll;
} )();
