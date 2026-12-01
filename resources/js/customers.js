import { startOnboarding } from './onboarding';

window.addEventListener('load', () => {
    const dashboardElement = document.querySelector('#currency-tab');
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
                description: 'Click here to set your default currency. This will be used for all new expenses and invoices unless you specify otherwise.',
      

            }
        },
          {
            element: '#currency-cards',
            popover: {
                title: 'Total Expenses and Invoices',
                description: 'These cards show your total expenses and invoices in the selected currency.',
       
            }
        },
         {
            popover: {
                title: 'To Customers Page',
                description: 'And that is it! Click next to proceed to the Customers page and continue your onboarding there.',
                onNextClick: () => {
                              localStorage.setItem('driver_step', 0);
                            window.location.href = './customers';
                        
                },
            }
        }
    ]);
});
