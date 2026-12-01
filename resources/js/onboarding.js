import { driver } from 'driver.js';
import 'driver.js/dist/driver.css';

export function startOnboarding(steps) {
    const driverObj = driver({
        animate: true,
        smoothScroll: true,
        allowClose: false,
        showProgress: true,
        stagePadding: 8,
        stageRadius: 14,
        overlayColor: 'rgba(15, 23, 42, 0.55)',

        steps,

        onNextClick: () => {
            localStorage.setItem(
                'driver_step',
                driverObj.getActiveIndex()
            );
            driverObj.moveNext();
        },

        onPrevClick: () => driverObj.movePrevious(),

        onCloseClick: () => {
            localStorage.removeItem('driver_step');
            localStorage.removeItem('driver_active');
        }
    });

    const savedStep = localStorage.getItem('driver_step');
    driverObj.drive(savedStep ? parseInt(savedStep) : 0);

    localStorage.setItem('driver_active', 'true');
}
