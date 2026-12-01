import { startOnboarding } from './onboarding';



const initDashboardOnboarding = ()=> {
    const dashboardElement = document.querySelector('#currency-tab');
    //if (localStorage.getItem('dashboard_onboarding_completed') === 'true') return;
    if (!dashboardElement) return;

    startOnboarding([
        {
            element: '#currency-tab',
            popover: {
                title: 'Currency Selectors',
                description: `First, select your preferred currency for expenses here. You can change it anytime.
                It auto converts amounts based on current exchange rates.`,
            }
        },
        {
            element: '#default-currency-link',
            popover: {
                title: 'Set Default Currency',
                description: 'Click here to set your default currency.',
            }
        },
        {
            element: '#currency-cards',
            popover: {
                title: 'Total Expenses and Invoices',
                description: 'These cards show totals in the selected currency.',
            }
        },
        {
            element: '#user-settings-button',
            popover: {
                title: 'User Settings',
                description: 'Manage your account preferences here.',
            }
        },
        {
            popover: {
                title: "What's Next?",
                description: 'Proceed to Customers and create your first customer. To start with invoicing you need to have a customer.',
                onNextClick: () => {
                    localStorage.setItem('driver_step', 0);
                    //localStorage.setItem('dashboard_onboarding_completed', 'true');
                    window.location.href = './onboard-complete';
                },
            }
        }
    ]);
}

initDashboardOnboarding();

