import './bootstrap';

const initDayTabs = () => {
	const tabGroups = document.querySelectorAll('[data-day-tabs]');

	tabGroups.forEach((group) => {
		const scope = group.getAttribute('data-day-tabs');
		const buttons = group.querySelectorAll('button[data-day]');
		const panels = document.querySelectorAll(`[data-day-panels="${scope}"] .ite-day-panel`);

		const activate = (day) => {
			buttons.forEach((button) => {
				button.classList.toggle('active', button.getAttribute('data-day') === day);
			});
			panels.forEach((panel) => {
				panel.classList.toggle('active', panel.getAttribute('data-day') === day);
			});
		};

		if (buttons.length) {
			activate(buttons[0].getAttribute('data-day'));
		}

		buttons.forEach((button) => {
			button.addEventListener('click', () => activate(button.getAttribute('data-day')));
		});
	});
};

document.addEventListener('DOMContentLoaded', initDayTabs);
