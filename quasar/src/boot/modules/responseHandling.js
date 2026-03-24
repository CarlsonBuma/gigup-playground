'use strict';

/**
 ** Request Handling
 *  > Init: "boot/defaults"
 *  > Access: this.$toast()
 *
 * CTA:
 *  > loading: global response rendering
 *  > done(): close waiting notification
 *  > success(): response is successful
 *  > error(): there was an error
 *      > UI Error vs. Server Error 
 *      > errorHandling(): process accordingly     
 */
import { ref } from 'vue';
import { Loading, QSpinnerGears, Notify } from 'quasar';
import store from "src/stores/user.js";

export default class ResponseHandler {

    /**
     * Hanlding Server Response
     *  > Default Attributes
     *  > ErrorHandling 
     * @param {Object} router 
     * @param {Object} app 
     */
    constructor(router, app) {
        
        // Global Page Rendering Controll
        this.loadingGlobally = ref(false);

        // Quasar Notify
        this.showNotify = (message, type, duration) => {
            return Notify.create({
                classes: this.class,
                position: this.position,
                type: type,
                message: message,
                timeout: duration,
            });
        }

        // Setup
        this.app = app;
        this.router = router;
        this.progressBar = null;
        this.class = "toaster-container"
        this.position = 'bottom-right';
        this.durationSuccess = 1900;
        this.durationError = 5500;
        this.message = '';
        this.defaultLoadMessage = "Processing data. Please wait..."
        this.defaultSuccessMessage = "Success.";
        this.defaultErrorMessage = "Ops, some error occured.";
    }

    get loading() {
        return this.loadingGlobally.value;
    }

    set loading(val) {
        this.loadingGlobally.value = val;
    }

    load(message = this.defaultLoadMessage) {
        Loading.show({
            boxClass: 'page-loading-block',
            spinner: QSpinnerGears,
            message: message,
        })
        return true;
    }

    done() {
        Loading.hide();
        return false;
    }

    success(successMessage = this.defaultSuccessMessage) {
        this.done();
        this.showNotify(successMessage, 'positive', this.durationSuccess)
        return successMessage;
    }

    /**
     * Handle error
     *  > String (UI error) 
     *  > Object (Serverresponse)
     *      > Handle Response Error Status
     *
     * @param {*} responseError String | Object
     * @return { String } 
     */
    error(responseError) {
        try {

            // END
            this.done();

            // UI error
            if (typeof responseError === 'string') 
                this.message = responseError
            
            // Error by response
            else if (typeof responseError === 'object') {
                // Error response by server
                if(responseError.data) {
                    this.handleServerError(responseError);
                    this.message = responseError.data.message 
                        ?  responseError.data.message
                        :  responseError.status
                            ? responseError.status
                            : this.defaultErrorMessage;
                } 
                
                // Error response by client
                else if (responseError.message) {
                    this.message = responseError.message;
                }
            }
        } catch (error) {
            this.message = error.message ?? error;
        } finally {
            try {
                this.showNotify(this.message, 'negative', this.durationError)
            } catch (error) {
                console.log('response.handling.error', error)
            }
        }
        
        console.log('response.error', this.message)
        return this.message;
    }

    /**
     * Handle server-side errors based on status + custom flags
     */
    handleServerError(error) {
        const { status, data } = error;

        // 401 – No access to feature
        if (status === 401 && data?.status === "invalid_access_token") {
            store().removeAccessToken(data.access_token);
            this.router.push("/");
            throw new Error(data.message ?? "Access denied.");
        }

        // 401 – Email not verified
        if (status === 401 && data?.status === "email_not_verified") {
            this.router.push({
                name: "EmailVerificationRequest",
                params: { email: data.email }
            });
            throw new Error(data.message ?? "Please verify your email.");
        }

        // 401 – Generic unauthorized
        if (status === 401) {
            this.router.push("/");
            throw new Error(
                data?.message
                ?? error.statusText
                ?? "Unauthorized! Please try again."
            );
        }

        // Default server error
        throw new Error(
            data?.message
            ?? error.statusText
            ?? this.defaultErrorMessage
        );
    }
}
